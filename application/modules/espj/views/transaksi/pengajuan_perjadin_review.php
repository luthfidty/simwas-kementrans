
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>


<style type="text/css">
	.fcorange {
		color: #f96d01;
	}
	.bgorange {
		background: #f96d01;
	}
	.fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
	.fcdarkblue {
		color: darkblue;
	}
	.box-border {
		position: initial !important;
		border: 1px solid #cccccc;
		box-shadow: rgb(3 18 26 / 20%) 0px 1px 2px;
		margin-bottom: 15px;
		border-radius: 6px !important;
	}
	.content-list::-webkit-scrollbar {
		display: none;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.card-header-title {
		position: absolute;
		bottom: 8px;
	}
	.img-circle-sm {
		width: 30px;height: 30px;border-radius: 10px;
	}
	.tvalign {
		vertical-align: middle !important;
	}
	#map {
		width: 100%;
		height: 200px;
	}
	.gmnoprint {
		display: none;
	}
	.lha {
		font-family: Arial, Helvetica, sans-serif;
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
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
	.table tr {
		cursor: pointer;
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
	.tr-spj:hover {
		background: #42DCA3;
		cursor: pointer;
		color: white;
		font-weight: 800;
	}
	.tr-spj {
		background: aliceblue;
		cursor: pointer;
	}
	.tr-my-spj {
		background: lightseagreen !important;
		color: white !important;
		font-weight: 400;
	}
	.bukti-spj {
		border-bottom: 1px dashed #b2b2b2;
	}
	.bukti-spj:hover {
		background: aliceblue;
		cursor: pointer;
	}
	.nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
		color: #fd7e14;
		font-weight: 800;
		border-top: 2px solid;
	}
	.card-primary.card-outline-tabs>.card-header a.active {
		color: #212529;
		border-top: 3px solid #212529;
		font-weight: 800;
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

	.alert-primary {
		-webkit-animation: primary 1000ms infinite;
		-moz-animation: primary 1000ms infinite;
		-o-animation: primary 1000ms infinite;
		animation: primary 1000ms infinite;
	}

	@-webkit-keyframes primary {
		0% { background-color: #0069d9; -webkit-box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; -webkit-box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; -webkit-box-shadow: 0 0 3px #0069d9; }
	}

	@-moz-keyframes primary {
		0% { background-color: #0069d9; -moz-box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; -moz-box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; -moz-box-shadow: 0 0 3px #0069d9; }
	}

	@-o-keyframes primary {
		0% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
	}

	@keyframes primary {
		0% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
	}

	.alert-warning {
		-webkit-animation: warning 1000ms infinite;
		-moz-animation: warning 1000ms infinite;
		-o-animation: warning 1000ms infinite;
		animation: warning 1000ms infinite;
	}

	@-webkit-keyframes warning {
		0% { background-color: #f27c21; -webkit-box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; -webkit-box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; -webkit-box-shadow: 0 0 3px #f27c21; }
	}

	@-moz-keyframes warning {
		0% { background-color: #f27c21; -moz-box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; -moz-box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; -moz-box-shadow: 0 0 3px #f27c21; }
	}

	@-o-keyframes warning {
		0% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
	}

	@keyframes warning {
		0% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
	}

	.alert-success {
		-webkit-animation: success 1000ms infinite;
		-moz-animation: success 1000ms infinite;
		-o-animation: success 1000ms infinite;
		animation: success 1000ms infinite;
	}

	@-webkit-keyframes success {
		0% { background-color: #28a745; -webkit-box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; -webkit-box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; -webkit-box-shadow: 0 0 3px #28a745; }
	}

	@-moz-keyframes success {
		0% { background-color: #28a745; -moz-box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; -moz-box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; -moz-box-shadow: 0 0 3px #28a745; }
	}

	@-o-keyframes success {
		0% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
	}

	@keyframes success {
		0% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
	}
	tr[aria-expanded="true"]{
		background-color: #42DCA3;
		color: white;
		font-weight: 800;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	dl, ol, ul {
		padding-left: 1rem;
		margin-top: 0;
		margin-bottom: 0.5rem;
	}
	.square-indicator {
		width: 10px;
		height: 10px;
		display: inline-block;
	}
	.border-dot {
		border: 1px dashed grey;
	}
	.products-list>.item {
		padding: 0;
		padding-top: 0.50rem;
		padding-bottom: 0.50rem;
		border-bottom:1px #ccc dashed;
		border-radius:0;
		background: whitesmoke;
	}
	.products-list .product-img {
		float: left;
	}
	.products-list .product-title {
		color: #007bff;
		font-weight: 200;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}
	.products-list .product-info {
		margin-left: 100px;
	}
	.item-attachment-label {
		padding: 0;
		line-height: 50px;
		width: 90px;
		height: 50px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 14px;
		color: #5e6c84;
		background: rgba(9,30,66,.04);
		margin-right: 10px;
		margin-left: 10px;
		font-family: sans-serif;
	}
	.ul-attachment {
		max-height : 300px;
		overflow:auto;
		margin-bottom: 10px;
		border-radius: 5px;
	}
	.card-body.p-0 .table tbody>tr>td:last-of-type, .card-body.p-0 .table tbody>tr>th:last-of-type, .card-body.p-0 .table thead>tr>td:last-of-type, .card-body.p-0 .table thead>tr>th:last-of-type {
		padding-right: .3rem;
	}
	.card-body.p-0 .table tbody>tr>td:first-of-type, .card-body.p-0 .table tbody>tr>th:first-of-type, .card-body.p-0 .table thead>tr>td:first-of-type, .card-body.p-0 .table thead>tr>th:first-of-type {
		padding-left: .3rem;
	}

	.pic-1 {
		width: 80px;
		height: 60px;
		object-fit: cover;
	}
	.pic-2 {
		width: 50px;
		height: 30px;
		object-fit: cover;
	}
	.no_availaible {
		background: antiquewhite;
		text-align: center;
	}

	.chat-ai {
		text-align: left !important;
		background: #f8f9fa;
		border-radius: 8px;
		padding: 16px;
		font-family: "Courier New", monospace;
		font-size: 14px;
		line-height: 1.6;
		color: #333;
	}

	.ai-block {
		margin-bottom: 12px;
		border-left: 3px solid #007bff;
		padding-left: 10px;
	}

	.ai-title {
		color: #0056b3;
		font-weight: bold;
		margin-bottom: 4px;
	}
</style>
<?php
function tanggal_indo($tanggal, $cetak_hari = false){
	$hari = array ( 1 =>    'Senin',
		'Selasa',
		'Rabu',
		'Kamis',
		'Jumat',
		'Sabtu',
		'Minggu'
	);

	$bulan = array (1 =>   'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	$split    = explode('-', $tanggal);
	$tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];

	if ($cetak_hari) {
		$num = date('N', strtotime($tanggal));
		return $hari[$num] . ', ' . $tgl_indo;
	}
	return $tgl_indo;
}

if ($akses_ppk)
{
	if ($header->status == 0 || $header->status == 2 || $header->status == 4 || $header->status == 7)
	{
		$akses_manage = true;
	}
	else
	{
		$akses_manage = false;
	}
}
else if ($akses_bendahara)
{
	if ($header->status == 0 || $header->status == 4 || $header->status == 5)
	{
		$akses_manage = true;
	}
	else
	{
		$akses_manage = false;
	}
}
else
{
	if ($header->status == 0 || $header->status == 4)
	{
		$akses_manage = true;
	}
	else
	{
		$akses_manage = false;
	}
}
?>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<section class="content ffRoboto fw200">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title ffSystemUi fs16 fw400 mt-1"><i class="fa fa-info mr-1 fcred"></i> Pengajuan Perjalanan Dinas</h3>
						<?php
						if ($this->auth->role_id() == 20) 
						{
							?>
							<div class="card-tools">
								<div class="btn-group">
									<button type="button" class="btn btn-default btn-sm"><i class="ion-android-settings"></i> Action</button>
									<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
										<span class="sr-only">Toggle Dropdown</span>
										<div class="dropdown-menu" role="menu">
											<a class="dropdown-item hr-dash action-download-all fs14 fw200 hr-dash" title="Download Semua SPJ"><i class="fa fa-download fcorange mr-2"></i> Download Semua SPJ</a>
											<a class="dropdown-item hr-dash download-lampiran-all fs14 fw200 hr-dash" title="Download Semua Lampiran"><i class="fa fa-download fcorange mr-2"></i> Download Semua Lampiran</a>
											<a class="dropdown-item fs14 fw200 hr-dash cetak-spj-nominatif" title="Cetak Nominatif"><i class="fa fa-print mr-2"></i> Cetak Nominatif</a>
											<a class="dropdown-item fs14 fw200 hr-dash cetak-spj-visum" title="Cetak Lampiran Visum"><i class="fa fa-print mr-2"></i> Cetak Lampiran Visum</a>
										</div>
									</button>
								</div>
							</div>
							<?php
						}
						else
						{
							if ($lock == false)
							{
								?>
								<div class="card-tools">
									<button type="button" class="btn btn-success btn-sm share-whatsapp"><i class="fa fa-whatsapp"></i> Reminder WhatsApp<span class="ml-1 ffSystemUi fw800 dnone" id="timer-whatsapp"></span></button>
									<div class="btn-group">
										<button type="button" class="btn btn-default btn-sm"><i class="ion-android-settings"></i> Action</button>
										<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
											<span class="sr-only">Toggle Dropdown</span>
											<div class="dropdown-menu" role="menu">
												<?php
												if ($header->status == 0 || $header->status == 4 || $header->status == 2 && $akses_ppk || $header->status == 7 && $akses_ppk)
												{
													?>
													<a class="dropdown-item action-tambah-single fs14 fw200" title="Tambah Pengajuan SPJ"><i class="fa fa-plus-circle fcgreen mr-2"></i> Tambah Pengajuan SPJ</a>
													<a class="dropdown-item action-ubah-transportasi-all fs14 hr-dash fw200" title="Ubah Semua Biaya Transportasi"><i class="fa fa-pencil fcdarkblue mr-2"></i> Ubah Semua Biaya Transportasi</a>
													<a class="dropdown-item action-ubah-harian-all fs14 hr-dash fw200" title="Ubah Semua Uang Harian"><i class="fa fa-pencil fcdarkblue mr-2"></i> Ubah Semua Uang Harian</a>
													<a class="dropdown-item action-hapus-all fs14 fw200 hr-dash" title="Hapus Semua SPJ"><i class="fas fa-trash-alt fcred mr-2"></i> Hapus Semua SPJ</a>
													<?php
												}
												else
												{
													if ($akses_ppk && $header->status == 2)
													{
														?>
														<a class="dropdown-item action-tambah-single fs14 fw200" title="Tambah Pengajuan SPJ"><i class="fa fa-plus-circle fcgreen mr-2"></i> Tambah Pengajuan SPJ</a>
														<a class="dropdown-item action-ubah-transportasi-all fs14 hr-dash fw200" title="Ubah Semua Biaya Transportasi"><i class="fa fa-pencil fcdarkblue mr-2"></i> Ubah Semua Biaya Transportasi</a>
														<a class="dropdown-item action-ubah-harian-all fs14 hr-dash fw200" title="Ubah Semua Uang Harian"><i class="fa fa-pencil fcdarkblue mr-2"></i> Ubah Semua Uang Harian</a>
														<a class="dropdown-item action-hapus-all fs14 fw200 hr-dash" title="Hapus Semua SPJ"><i class="fas fa-trash-alt fcred mr-2"></i> Hapus Semua SPJ</a>
														<?php
													}
												}
												?>
												<!-- <a class="dropdown-item action-ubah-all fs14 fw200 hr-dash" title="Ubah Semua SPJ"><i class="fa fa-pencil fcgreen mr-2"></i> Ubah Semua SPJ</a> -->
												<a class="dropdown-item hr-dash action-download-all fs14 fw200 hr-dash" title="Download Semua SPJ"><i class="fa fa-download fcorange mr-2"></i> Download Semua SPJ</a>
												<?php
												if ($akses_ppk || $akses_bendahara || $this->auth->role_id() == 5 || $this->auth->role_id() == 8 || $this->auth->role_id() == 1)
												{
													?>
													<a class="dropdown-item hr-dash download-lampiran-all fs14 fw200 hr-dash" title="Download Semua Lampiran"><i class="fa fa-download fcorange mr-2"></i> Download Semua Lampiran</a>
													<a class="dropdown-item fs14 fw200 hr-dash cetak-spj-nominatif" title="Cetak Nominatif"><i class="fa fa-print mr-2"></i> Cetak Nominatif</a>
													<a class="dropdown-item fs14 fw200 hr-dash cetak-spj-visum" title="Cetak Lampiran Visum"><i class="fa fa-print mr-2"></i> Cetak Lampiran Visum</a>
													<?php
													if ($this->auth->role_id() != 8) {
														?>
														<a class="dropdown-item fs14 fw200 hr-dash export-cms-bri" title="Export Bahan CMS BRI"><i class="fa fa-file-excel-o mr-2"></i> Export Bahan CMS BRI</a>
														<a class="dropdown-item fs14 fw200 hr-dash export-cms-bri2" title="Export Bahan CMS BRI V.2"><i class="fa fa-file-excel-o mr-2"></i> Export Bahan CMS BRI V.2</a>
														<?php
													}
													?>
													<?php
													if ($header->status == 5 || $header->status == 6)
													{
														?>
														<a class="dropdown-item fs14 fw200 hr-dash manage-mak" title="Penyesuaian Mata Anggaran"><i class="fa fa-exchange fcblue mr-2"></i> Penyesuaian Mata Anggaran</a>
														<?php
													}
												}
												?>
												<a class="dropdown-item hr-dash fs14 fw200 monitoring-bukti-fisik" id="ALL" title="Monitoring Penyerahan Bukti Fisik"><i class="fas fa-binoculars fcgreen mr-2"></i> Monitoring Penyerahan Bukti Fisik</a>
											</div>
										</button>
									</div>
								</div>
								<?php
							}
						}
						?>
					</div>
					<div class="card-body fs14 content-list pb-0" style="overflow: auto;">
						<div class="row">
							<?php
							if ($header->status == 0 || $header->status == 1 || $header->status == 4)
							{
								?>
								<div class="col-sm-12">
									<div class="form-group row mb-0">
										<label class="col-sm-2">Tahun Anggaran</label>
										<div class="col-sm-2">
											<p class="fcgrey fw200"><?=$header->tahun_anggaran?></p>
										</div>
									</div>
									<div class="form-group row mb-0">
										<label class="col-sm-2">Kode Pengajuan</label>
										<div class="col-sm-4">
											<p class="fcgrey fw200"><?=$header->kode_pengajuan?></p>
										</div>
									</div>
									<div class="form-group row mb-2">
										<label class="col-sm-2">Uraian SPJ</label>
										<div class="col-sm-10">
											<p class="fcgrey fw200">
												<?=$header->uraian?>
												<?php 
												if ($this->auth->role_id() != 20) 
												{
													if ($header->status == 0 || $header->status == 4 || $akses_ppk || $akses_bendahara)
													{
														?>
														<a class="btn badge badge-primary action-ubah-judul" title="Ubah Judul SPJ"><i class="fa fa-pencil fcwhite"></i> <b class="fcwhite">Ubah</b></a>
														<?php
													}
												}
												?>
											</p>
										</div>
									</div>
									<?php
									if ($detail->rincian_output != '')
									{
										?>
										<div class="form-group row mb-0">
											<label class="col-sm-2">Rincian Output</label>
											<div class="col-sm-10">
												<p class="fcgrey fw200"><?=$detail->rincian_output?></p>
											</div>
										</div>
										<?php
									}
									else
									{
										?>
										<div class="form-group row mb-0">
											<label class="col-sm-2">Rincian Output</label>
											<div class="col-sm-10">
												<p class="fcgrey fw200">NON-PKPT/PKPP</p>
											</div>
										</div>
										<?php
									}
									?>
									<?php
									if ($detail->sub_detail_ro != '')
									{
										?>
										<div class="form-group row mb-0">
											<label class="col-sm-2">Sub Detail RO</label>
											<div class="col-sm-10">
												<p class="fcgrey fw200"><?=$detail->sub_detail_ro?></p>
											</div>
										</div>
										<?php
									}
									?>
									<div class="form-group row mb-3">
										<label class="col-sm-2">Tanggal Pelaksanaan</label>
										<div class="col-sm-9" style="align-self: center;"><button type="button" class="btn btn-sm btn-tool fcdarkblue" style="background: #e8e8e8;"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></button></div>
									</div>
									<div class="form-group row mb-0">
										<label class="col-sm-2">Angkutan Transportasi</label>
										<div class="col-sm-4">
											<p class="fcgrey fw200"><?=$detail_pelaksana[0]->angkutan?></p>
										</div>
									</div>
									<div class="form-group row mb-0">
										<label class="col-sm-2">Lokasi Tujuan</label>
										<div class="col-sm-10">
											<?php
											if ($lokasi)
											{
												foreach ($lokasi as $r_lokasi)
												{
													if ($detail->jenis_perjadin == 1)
													{
														?>
														<p class="fcgrey fw200"><i class="ion-android-pin"></i> <?=$r_lokasi->negara_nama?></p>
														<?php
													}
													else
													{
														?>
														<p class="fcgrey fw200"><i class="ion-android-pin"></i> <?=$r_lokasi->provinsi_nama?><?php if ($r_lokasi->kota_nama != '') { echo ", ".$r_lokasi->kota_nama; } ?></p>
														<?php
													}
												}
											}
											?>
										</div>
									</div>
								</div>
								<?php
							}
							else
							{
								?>
								<div class="col-sm-7">
									<div class="form-group row mb-0">
										<label class="col-sm-4">Tahun Anggaran</label>
										<div class="col-sm-2">
											<p class="fcgrey fw200"><?=$header->tahun_anggaran?></p>
										</div>
									</div>
									<div class="form-group row mb-0">
										<label class="col-sm-4">Kode Pengajuan</label>
										<div class="col-sm-4">
											<p class="fcgrey fw200"><?=$header->kode_pengajuan?></p>
										</div>
									</div>
									<div class="form-group row mb-2">
										<label class="col-sm-4">Uraian SPJ</label>
										<div class="col-sm-8">
											<p class="fcgrey fw200">
												<?=$header->uraian?>
												<?php 
												if ($this->auth->role_id() != 20) 
												{
													if ($header->status == 0 || $header->status == 4 || $akses_ppk || $akses_bendahara)
													{
														?>
														<a class="btn badge badge-primary action-ubah-judul" title="Ubah Judul SPJ"><i class="fa fa-pencil fcwhite"></i> <b class="fcwhite">Ubah</b></a>
														<?php
													}
												}
												?>
											</p>
										</div>
									</div>
									<?php
									if ($detail->rincian_output != '')
									{
										?>
										<div class="form-group row mb-0">
											<label class="col-sm-4">Rincian Output</label>
											<div class="col-sm-8">
												<p class="fcgrey fw200"><?=$detail->rincian_output?></p>
											</div>
										</div>
										<?php
									}
									else
									{
										?>
										<div class="form-group row mb-0">
											<label class="col-sm-4">Rincian Output</label>
											<div class="col-sm-8">
												<p class="fcgrey fw200">NON-PKPT/PKPP</p>
											</div>
										</div>
										<?php
									}
									?>
									<?php
									if ($detail->sub_detail_ro != '')
									{
										?>
										<div class="form-group row mb-0">
											<label class="col-sm-4">Sub Detail RO</label>
											<div class="col-sm-8">
												<p class="fcgrey fw200"><?=$detail->sub_detail_ro?></p>
											</div>
										</div>
										<?php
									}
									?>
									<div class="form-group row mb-3">
										<label class="col-sm-4">Tanggal Pelaksanaan</label>
										<div class="col-sm-8" style="align-self: center;"><button type="button" class="btn btn-sm btn-tool fcdarkblue" style="background: #e8e8e8;"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></button></div>
									</div>
									<div class="form-group row mb-0">
										<label class="col-sm-4">Angkutan Transportasi</label>
										<div class="col-sm-4">
											<p class="fcgrey fw200"><?=$detail_pelaksana[0]->angkutan?></p>
										</div>
									</div>
									<div class="form-group row mb-0">
										<label class="col-sm-4">Lokasi Tujuan</label>
										<div class="col-sm-8">
											<?php
											if ($lokasi)
											{
												foreach ($lokasi as $r_lokasi)
												{
													if ($detail->jenis_perjadin == 1)
													{
														?>
														<p class="fcgrey fw200"><i class="ion-android-pin"></i> <?=$r_lokasi->negara_nama?></p>
														<?php
													}
													else
													{
														?>
														<p class="fcgrey fw200"><i class="ion-android-pin"></i> <?=$r_lokasi->provinsi_nama?><?php if ($r_lokasi->kota_nama != '') { echo ", ".$r_lokasi->kota_nama; } ?></p>
														<?php
													}
												}
											}
											?>
										</div>
									</div>
								</div>
								<div class="col-sm-5">
									<div class="form-group row">
										<label class="col-sm-4">Nomor SPD</label>
										<div class="col-sm-8">
											<input type="text" name="nomor_spj" value="<?php if ($header->nomor_spj != '') { echo $header->nomor_spj; } else { echo $detail->nomor_spd; } ?>" class="form-control form-control-sm" placeholder="Nomor SPD" <?=$readonly?>>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-4">Kode SPD</label>
										<div class="col-sm-8">
											<input type="text" name="kode_spj" value="<?php if ($header->kode_spj != '') { echo $header->kode_spj; } else { echo $detail->kode_spd; } ?>" class="form-control form-control-sm" placeholder="Kode SPD" <?=$readonly?>>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-4">Nomor Bukti</label>
										<div class="col-sm-8">
											<input type="text" name="nomor_bukti" value="<?=$header->nomor_bukti?>" class="form-control form-control-sm" placeholder="Nomor Bukti" <?=$readonly?>>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-4">MAK</label>
										<div class="col-sm-8">
											<input type="text" name="mak" value="<?php if ($header->mak != '') { echo $header->mak; } else { echo $detail->usulan_mak; } ?>" class="form-control form-control-sm" placeholder="MAK" <?=$readonly?>>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-4">Akun</label>
										<div class="col-sm-8">
											<?= form_dropdown('akun', $list_akun, set_value('akun', isset($default['akun']) ? $default['akun'] : $header->akun), '', "id='akun' class='form-control form-control-sm select2' style='width: 100%;' required $disabled") ?>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-4">Keterangan Lain</label>
										<div class="col-sm-8">
											<textarea name="keterangan_lain" class="form-control form-control-sm" placeholder="Keterangan Lain" rows="4" <?=$readonly?>><?=$header->keterangan_lain?></textarea>
										</div>
									</div>
								</div>
								<?php
							}
							?>
							<div class="col-sm-12">
								<div class="form-group row mb-2 mt-2">
									<div class="col-sm-12">
										<ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
											<li class="nav-item">
												<a class="nav-link fcgrey active" id="spdactive-tab" data-toggle="pill" href="#spdactive" role="tab" aria-controls="spdactive" aria-selected="true"><i class="fa fa-check-circle mr-1"></i> SPJ Active (<?=rupiah2(COUNT($detail_pelaksana))?>)</a>
											</li>
											<li class="nav-item">
												<a class="nav-link fcgrey" id="spdwaiting-tab" data-toggle="pill" href="#spdwaiting" role="tab" aria-controls="spdwaiting" aria-selected="false"><i class="fa fa-clock-o mr-1"></i> SPJ Waiting (<?=rupiah2(COUNT($detail_pelaksana_waiting) + COUNT($detail_pelaksana_waiting2))?>)</a>
											</li>
											<li class="nav-item">
												<a class="nav-link fcgrey" id="spdnonactive-tab" data-toggle="pill" href="#spdnonactive" role="tab" aria-controls="spdnonactive" aria-selected="false"><i class="fa fa-ban mr-1"></i> SPJ Non Active (<?=rupiah2(COUNT($detail_pelaksana_non))?>)</a>
											</li>
											<?php
											if ($this->auth->user_id() == 582)
											{
												?>
												<li class="nav-item">
													<a class="nav-link fcgrey" id="spdabsensi-tab" data-toggle="pill" href="#spdabsensi" role="tab" aria-controls="spdabsensi" aria-selected="false"><i class="fa fa-hand-paper-o mr-1"></i> SPJ Absensi</a>
												</li>
												<?php
											}
											?>
											<li class="nav-item ml-1" style="align-self:center;">
												<div style="border: 1px dashed #ccc;padding: 5px 10px;">
													<span><b>Indikator : </b></span>
													<span class="alert-primary square-indicator ml-1"></span> <i class="fcgrey">Double Tanggal SPJ</i>
													<span class="alert-warning square-indicator ml-2"></span> <i class="fcgrey">Double Penugasan</i>
													<span class="alert-danger square-indicator ml-2"></span> <i class="fcgrey">Blokir Penugasan</i>
												</div>
											</li>
										</ul>
										<div class="tab-content" id="custom-content-below-tabContent">
											<div class="tab-pane fade active show" id="spdactive" role="tabpanel" aria-labelledby="spdactive-tab">
												<table class="table table-sm table-bordered table-hover" id="datatable" width="100%">
													<thead>
														<tr style="background: aliceblue;">
															<td align="center">No.</td>
															<td align="center">Nama</td>
															<td align="center">Biaya Transportasi</td>
															<td align="center">Uang Harian</td>
															<td align="center">Biaya Penginapan</td>
															<td align="center">Uang Representasi</td>
															<td align="center">Subtotal</td>
															<td align="center">Uang Muka</td>
															<td align="center">Sisa</td>
															<?php
															if ($header->status == 2 || $header->status == 7)
															{
																if ($akses_ppk)
																{
																	?>
																	<td align="center">Verifikasi <input type="checkbox" name="sesuai_all" value="1" class="form-control cb-sesuai-all" style="width: 17px;height: 17px;cursor: pointer;" <?php if (!$cek_user_verifikasi) { echo "checked"; } ?>></td>
																	<td align="center">Verifikasi2 <input type="checkbox" name="sesuai_all" value="1" class="form-control cb-sesuai2-all" style="width: 17px;height: 17px;cursor: pointer;" <?php if (!$cek_user_verifikasi2) { echo "checked"; } ?>></td>
																	<?php
																}
															}
															else if ($header->status == 5)
															{
																if ($akses_bendahara || $this->auth->role_id() == 5 || $this->auth->role_id() == 14)
																{
																	?>
																	<td align="center">Bayar <input type="checkbox" name="bayar_all" value="1" class="form-control cb-bayar-all" style="width: 17px;height: 17px;cursor: pointer;" <?php if (!$cek_user_bayar) { echo "checked"; } ?>></td>
																	<?php
																}
															}
															?>
															<?php
															if ($lock == false)
															{
																?>
																<td align="center">Aksi</td>
																<?php
															}
															?>
														</tr>
													</thead>
													<tbody>
														<?php
														$no_pelaksana  = 1;
														$ttransportasi = 0;
														$tharian       = 0;
														$tpenginapan   = 0;
														$trepresentasi = 0;
														$tuangmuka     = 0;
														$tsubtotal     = 0;
														$tsisa         = 0;
														if ($detail_pelaksana)
														{
															foreach ($detail_pelaksana as $row)
															{
																$transportasi  = $this->spj_model->sum_biaya_spj($spj_id, $row->id, 1);
																$harian        = $this->spj_model->sum_biaya_spj($spj_id, $row->id, 2);
																$penginapan    = $this->spj_model->sum_biaya_spj($spj_id, $row->id, 3);
																$representasi  = $this->spj_model->sum_biaya_spj($spj_id, $row->id, 4);
																$uangmuka      = $this->spj_model->sum_biaya_spj($spj_id, $row->id, 5);
																$sub_total     = $transportasi->sub_total + $harian->sub_total + $penginapan->sub_total + $representasi->sub_total;
																$sisa          = $sub_total - $uangmuka->sub_total;
																$ttransportasi += $transportasi->sub_total;
																$tharian       += $harian->sub_total;
																$tpenginapan   += $penginapan->sub_total;
																$trepresentasi += $representasi->sub_total;
																$tuangmuka     += $uangmuka->sub_total;
																$tsubtotal     += $sub_total;
																$tsisa         += $sisa;

																// Cek Visum
																$lampiran_visum = $this->spj_model->get_bukti_visum_pelaksana($internal_id, $spj_id, $row->id);

																if ($sisa < 0)
																{
																	$fcolor = 'red';
																}
																else
																{
																	$fcolor = 'green';
																}

																if ($row->my_user == $this->auth->user_id())
																{
																	$bgCurrentSpj    = 'tr-my-spj';
																	$fcolor          = 'white';
																	$icatatancolor   = 'fcwhite';
																	$ivisumcolor     = 'fcwhite';
																	$isignaturecolor = 'fcwhite';
																}
																else
																{
																	$bgCurrentSpj    = '';
																	$fcolor          = $fcolor;
																	$icatatancolor   = 'fcred';
																	$ivisumcolor     = 'fcprimary';
																	$isignaturecolor = 'fcgreen';
																}

																// CHECK DOUBLE SPJ
																$spj_double = $this->spj_model->cek_double_spj($internal_id, $row->auditor_id, $row->date);

																// CHECK DOUBLE PENUGASAN
																// $penugasan_block  = $this->spj_model->cek_double_penugasan1_block($detail->start_date, $detail->end_date, $internal_id, $row->auditor_id);
																// $penugasan_double = $this->spj_model->cek_double_penugasan($detail->start_date, $detail->end_date, $internal_id, $row->auditor_id);

																if ($spj_double)
																{
																	$spj_class_tr    = 'alert-primary square-indicator show-spj-'.$row->id;
																	$spj_show_double = true;
																}
																else
																{
																	$spj_class_tr    = '';
																	$spj_show_double = false;
																}

																if ($penugasan_block)
																{
																	$class_tr    = 'alert-danger square-indicator show-double';
																	$show_double = true;
																}
																else
																{
																	if ($penugasan_double)
																	{
																		$class_tr    = 'alert-warning square-indicator show-double';
																		$show_double = true;
																	}
																	else
																	{
																		$class_tr    = '';
																		$show_double = false;
																	}
																}
																?>
																<tr class="<?=$bgCurrentSpj?>">
																	<td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
																	<td data-toggle="collapse" data-target="#tr-<?=$internal_id?>-<?=$spj_id?>-<?=$row->id?>" aria-expanded="false" aria-controls="tr-<?=$internal_id?>-<?=$spj_id?>-<?=$row->id?>" class="accordion-toggle tvalign open-detail"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?php if ($spj_show_double == true) { echo '<span class="'.$spj_class_tr.'" id="'.$row->auditor_id.'|'.$row->date.'" title="Lihat SPJ Lain"></span>'; }?> <?php if ($show_double == true) { echo '<span class="'.$class_tr.'" id="'.$row->auditor_id.'" title="Lihat Kegiatan Lain"></span>'; }?> <?=$row->nama?> <?php if (trim($row->catatan_ppk) != '' || trim($row->catatan_bendahara) != '') { echo '<i class="ion-clipboard '.$icatatancolor.' fw800 fs16 ml-1" title="Terdapat Catatan"></i></span>'; }?> <?php if ($lampiran_visum) { echo '<i class="fa fa-vimeo '.$ivisumcolor.' fw800 fs16 ml-1" title="Visum Tersedia"></i>'; } ?> <?php if ($row->ttd == 1) { echo '<i class="fas fa-signature '.$isignaturecolor.' fw800 fs16 ml-1" title="Sudah Tanda Tangan"></i>'; } ?> <i class="fa fa-caret-down mt-2 fcorange" style="float: right;"></i></td>
																	<td align="right" width="8%" class="tvalign"><?=rupiah2($transportasi->sub_total)?></td>
																	<td align="right" width="8%" class="tvalign"><?=rupiah2($harian->sub_total)?></td>
																	<td align="right" width="8%" class="tvalign"><?=rupiah2($penginapan->sub_total)?></td>
																	<td align="right" width="8%" class="tvalign"><?=rupiah2($representasi->sub_total)?></td>
																	<td align="right" width="8%" class="tvalign <?=$bgCurrentSpj?>" style="background: aliceblue;"><?=rupiah2($sub_total)?></td>
																	<td align="right" width="8%" class="tvalign"><?=rupiah2($uangmuka->sub_total)?></td>
																	<td align="right" width="8%" class="tvalign" style="color: <?=$fcolor?>;"><?=rupiah2($sisa)?></td>
																	<?php
																	if ($header->status == 2 || $header->status == 7)
																	{
																		if ($akses_ppk)
																		{
																			?>
																			<td align="center" class="tvalign"><input type="checkbox" name="sesuai[]" value="1" class="form-control cb-sesuai" id="cb-sesuai-<?=$row->id?>" style="width: 16px;height: 16px;cursor: pointer;" <?php if ($row->verifikasi == 1) { echo"checked"; } ?>><?php if ($row->verifikasi == 1) { echo $row->verifikator; } ?></td>
																			<td align="center" class="tvalign"><input type="checkbox" name="sesuai[]" value="1" class="form-control cb-sesuai2" id="cb-sesuai2-<?=$row->id?>" style="width: 16px;height: 16px;cursor: pointer;" <?php if ($row->verifikasi2 == 1) { echo"checked"; } ?>><?php if ($row->verifikasi2 == 1) { echo $row->verifikator2; } ?></td>
																			<?php
																		}
																	}
																	else if ($header->status == 5)
																	{
																		if ($akses_bendahara || $this->auth->role_id() == 5 || $this->auth->role_id() == 14)
																		{
																			?>
																			<td align="center" class="tvalign"><input type="checkbox" name="bayar[]" value="1" class="form-control cb-bayar" id="cb-bayar-<?=$row->id?>" style="width: 16px;height: 16px;cursor: pointer;" <?php if ($row->bayar == 1) { echo"checked"; } ?>></td>
																			<?php
																		}
																	}
																	?>

																	<?php
																	if ($this->auth->role_id() == 20) 
																	{
																		?>
																		<td align="center" width="10%" class="tvalign">
																			<div class="btn-group">
																				<button type="button" class="btn btn-default btn-sm">Tools</button>
																				<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																					<span class="sr-only">Toggle Dropdown</span>
																					<div class="dropdown-menu" role="menu">
																						<?php
																						if ($lampiran_pelaksana)
																						{
																							?>
																							<a class="dropdown-item hr-dash fs14 fw200 download-lampiran" id="<?=$row->id?>" title="Download Semua Lampiran"><i class="fa fa-download fcorange mr-2"></i> Download Semua Lampiran</a>
																							<?php
																						}
																						?>
																						<a class="dropdown-item hr-dash fs14 fw200 cetak-pengajuan-spj" id="<?=$row->id?>" title="Cetak Pengajuan SPJ"><i class="fa fa-print mr-2"></i> Cetak Pengajuan SPJ</a>
																					</div>
																				</button>
																			</div>
																		</td>
																		<?php
																	}
																	else
																	{
																		if ($lock == false)
																		{
																			?>
																			<td align="center" width="10%" class="tvalign">
																				<div class="btn-group">
																					<button type="button" class="btn btn-default btn-sm">Tools</button>
																					<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																						<span class="sr-only">Toggle Dropdown</span>
																						<div class="dropdown-menu" role="menu">
																							<?php
																							if ($header->status == 2 || $header->status == 7)
																							{
																								if ($akses_ppk)
																								{
																									?>
																									<a class="dropdown-item hr-dash fs14 fw200 add-note-ppk" id="<?=$row->id?>" title="Tambahkan Catatan PPK"><i class="fa fa-sticky-note-o fcgreen mr-2"></i> Tambahkan Catatan PPK</a>
																									<?php
																								}
																							}
																							else if ($header->status == 5)
																							{
																								if ($akses_bendahara)
																								{
																									?>
																									<a class="dropdown-item hr-dash fs14 fw200 add-note-bendahara" id="<?=$row->id?>" title="Tambahkan Catatan Bendahara"><i class="fa fa-sticky-note-o fcgreen mr-2"></i> Tambahkan Catatan Bendahara</a>
																									<?php
																								}
																							}
																							else if ($akses_ppk || $akses_bendahara || $this->auth->role_id() == 5)
																							{
																								if ($lampiran_pelaksana)
																								{
																									?>
																									<a class="dropdown-item hr-dash fs14 fw200 download-lampiran" id="<?=$row->id?>" title="Download Semua Lampiran"><i class="fa fa-download fcorange mr-2"></i> Download Semua Lampiran</a>
																									<?php
																								}
																							}
																							?>
																							<a class="dropdown-item hr-dash fs14 fw200 cetak-pengajuan-spj" id="<?=$row->id?>" title="Cetak Pengajuan SPJ"><i class="fa fa-print mr-2"></i> Cetak Pengajuan SPJ</a>
																							<?php
																							if ($akses_manage == true)
																							{
																								?>
																								<a class="dropdown-item hr-dash fs14 fw200 ubah-pengajuan-spj" id="<?=$row->id?>" title="Ubah Pengajuan SPJ"><i class="fa fa-pencil fcblue mr-2"></i> Ubah Pengajuan SPJ</a>
																								<a class="dropdown-item hr-dash fs14 fw200 mapping-urutan-komponen" id="<?=$row->id?>" title="Mapping Urutan Komponen SPJ"><i class="fa fa-sort-amount-asc fcgreen mr-2"></i> Mapping Urutan Komponen SPJ</a>
																								<?php
																							}
																							?>
																							<?php
																							if ($akses_ppk || $akses_bendahara || $this->auth->role_id() == 5)
																							{
																								?>
																								<a class="dropdown-item hr-dash fs14 fw200 manage-bukti-spj" id="<?=$row->id?>" title="Manage Bukti Pertanggungjawaban"><i class="fa fa-cloud-upload fcorange mr-2"></i> Manage Bukti Pertanggungjawaban</a>
																								<?php
																							}
																							else
																							{
																								if ($header->status == 0 || $header->status == 4)
																								{
																									?>
																									<a class="dropdown-item hr-dash fs14 fw200 manage-bukti-spj" id="<?=$row->id?>" title="Manage Bukti Pertanggungjawaban"><i class="fa fa-cloud-upload fcorange mr-2"></i> Manage Bukti Pertanggungjawaban</a>
																									<?php
																								}
																							}
																							?>
																							<a class="dropdown-item hr-dash fs14 fw200 monitoring-bukti-fisik" id="<?=$row->id?>" title="Monitoring Penyerahan Bukti Fisik"><i class="fas fa-binoculars fcgreen mr-2"></i> Monitoring Penyerahan Bukti Fisik</a>
																							<?php
																							if ($akses_manage == true)
																							{
																								?>
																								<a class="dropdown-item hr-dash fs14 fw200 hapus-pengajuan-spj" id="<?=$row->id?>" title="Hapus Pengajuan SPJ"><i class="fas fa-trash-alt fcred mr-2"></i> Hapus Pengajuan SPJ</a>
																								<?php
																							}
																							?>
																						</div>
																					</button>
																				</div>
																			</td>
																			<?php
																		}
																	}
																	?>
																</tr>
																<tr>
																	<td class="hiddenRow" colspan="<?php if ($header->status == 2 || $header->status == 5) { echo '12'; } else if ($header->status == 7) { echo '11'; } else { echo '10'; } ?>">
																		<div class="accordian-body collapse" id="tr-<?=$internal_id?>-<?=$spj_id?>-<?=$row->id?>" data-parent="#datatable">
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
																	<?php
																	if ($header->status == 2 || $header->status == 5 || $header->status == 7)
																	{
																		if ($akses_bendahara)
																		{
																			if ($header->status == 2 || $header->status == 7) 
																			{
																				?>
																				<td class="dnone"></td>
																				<td class="dnone"></td>
																				<?php
																			} 
																			else 
																			{
																				?>
																				<td class="dnone"></td>
																				<?php
																			}
																		}
																		else if ($akses_ppk) 
																		{
																			if ($header->status == 2 || $header->status == 7) 
																			{
																				?>
																				<td class="dnone"></td>
																				<td class="dnone"></td>
																				<?php
																			} 
																			else 
																			{
																				?>
																				<td class="dnone"></td>
																				<?php
																			}
																		}
																		else if ($header->status == 5 && $this->auth->role_id() == 5)
																		{
																			?>
																			<td class="dnone"></td>
																			<?php
																		}
																	}
																	?>
																	<td class="dnone"></td>
																</tr>
																<?php
																if ($spj_double)
																{
																	?>
																	<script type="text/javascript">
																	// SHOW DOUBLE SPJ
																		$('.show-spj-<?=$row->id?>').bind('click', function(e) {
																			$.ajax({
																				url: '<?php echo site_url(); ?>espj/transaksi/get_double_spj/<?=base64_encode($internal_id)?>/<?=base64_encode($row->auditor_id)?>/<?=base64_encode($row->date)?>',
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
																					$.unblockUI();
																					$('#activator').html(data);
																				}
																			});
																		});
																	</script>
																	<?php
																}
															}
														}
														?>
													</tbody>
													<tfoot>
														<tr class="fw800" style="background: aliceblue;">
															<td colspan="2" align="center">Total</td>
															<td align="right"><?=rupiah2($ttransportasi)?></td>
															<td align="right"><?=rupiah2($tharian)?></td>
															<td align="right"><?=rupiah2($tpenginapan)?></td>
															<td align="right"><?=rupiah2($trepresentasi)?></td>
															<td align="right"><?=rupiah2($tsubtotal)?></td>
															<td align="right"><?=rupiah2($tuangmuka)?></td>
															<td align="right"><?=rupiah2($tsisa)?></td>
															<?php
															if ($header->status == 2 || $header->status == 5 || $header->status == 7)
															{
																if ($header->status == 2 || $header->status == 7)
																{
																	if ($akses_ppk)
																	{
																		?>
																		<td>&nbsp;</td>
																		<td>&nbsp;</td>
																		<?php
																	}
																}
																else
																{
																	if ($akses_bendahara || $this->auth->role_id() == 5 || $this->auth->role_id() == 14)
																	{
																		?>
																		<td>&nbsp;</td>
																		<?php
																	}
																}
															}
															?>
															<?php
															if ($lock == false)
															{
																?>
																<td>&nbsp;</td>
																<?php
															}
															?>
														</tr>
													</tfoot>
												</table>
											</div>
											<div class="tab-pane fade" id="spdwaiting" role="tabpanel" aria-labelledby="spdwaiting-tab" style="overflow:auto;">
												<table class="table table-sm table-bordered table-hover mt-2 mb-0" id="datatable2" width="100%">
													<thead>
														<tr style="background: aliceblue;">
															<td align="center"colspan="8" class="fw800"><i class="fa fa-check-circle fcgreen"></i> SUDAH VERIFIKASI SPD</td>
														</tr>
														<tr style="background: aliceblue;">
															<td align="center" colspan="2">No.</td>
															<td align="center">Nama</td>
															<td align="center">NIP</td>
															<td align="center">Jabatan</td>
															<td align="center">Pangkat/Golongan</td>
															<td align="center">Satuan Kerja/Instansi</td>
															<?php
															if ($this->auth->role_id() != 20) 
															{
																if ($header->status == 0 || $header->status == 4 || $header->status == 2 && $akses_ppk || $header->status == 7 && $akses_ppk)
																{
																	?>
																	<td align="center" width="1%"></td>
																	<?php
																}
															}
															?>
														</tr>
													</thead>
													<tbody>
														<?php
														$no = 1;
														foreach ($detail_pelaksana_waiting as $row)
														{
															if ($row->hadir == 0)
															{
																$textdecor = 'text-decoration: line-through;color:red;';
															}
															else
															{
																$textdecor = '';
															}

															// CHECK DOUBLE PENUGASAN
														// $penugasan_block  = $this->spj_model->cek_double_penugasan1_block($detail->start_date, $detail->end_date, $internal_id, $row->auditor_id);
														// $penugasan_double = $this->spj_model->cek_double_penugasan($detail->start_date, $detail->end_date, $internal_id, $row->auditor_id);

															if ($penugasan_block)
															{
																$class_tr    = 'alert-danger square-indicator show-double';
																$show_double = true;
															}
															else
															{
																if ($penugasan_double)
																{
																	$class_tr    = 'alert-warning square-indicator show-double';
																	$show_double = true;
																}
																else
																{
																	$class_tr    = '';
																	$show_double = false;
																}
															}
															?>
															<tr>
																<td align="center" width="1%" style="<?=$textdecor?>"><?=$no++?></td>
																<td align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
																<td style="<?=$textdecor?>"><?php if ($show_double == true) { echo '<span class="'.$class_tr.'" id="'.$row->auditor_id.'" title="Lihat Kegiatan Lain"></span>'; }?> <?=$row->eksternal_nama?></td>
																<td style="<?=$textdecor?>"><?php if (trim($row->eksternal_nip) != '') { echo $row->eksternal_nip; } else { echo "-"; }?></td>
																<td style="<?=$textdecor?>"><?=$row->eksternal_jabatan?></td>
																<td style="<?=$textdecor?>"><?php if (trim($row->eksternal_panggol) != '') { echo $row->eksternal_panggol; } else { echo "-"; }?></td>
																<td style="<?=$textdecor?>"><?=$row->eksternal_instansi?></td>
																<?php
																if ($this->auth->role_id() != 20) 
																{
																	if ($header->status == 0 || $header->status == 4 || $header->status == 2 && $akses_ppk || $header->status == 7 && $akses_ppk)
																	{
																		if ($row->hadir == 1)
																		{
																			?>
																			<td align="center" width="12%">
																				<a class="btn btn-sm btn-success" href="<?=site_url().'espj/transaksi/pengajuan_detail/'.base64_encode($internal_id).'/'.base64_encode('SINGLE-ADD').'/'.base64_encode($spj_id).'/?idp='.$row->id?>" title="Tambah Pengajuan SPJ"><i class="fa fa-plus-circle"></i></a>
																				<button class="btn btn-sm btn-warning ubah-anggaran" id="<?=$row->id?>" title="Ubah Anggaran"><i class="fa fa-exchange"></i></button>
																				<a class="btn btn-sm btn-danger" onclick="confirm('Apakah anda yakin peserta atas nama <?=$row->eksternal_nama?> tidak bisa hadir?');" href="<?=site_url().'espj/transaksi/pengajuan_kehadiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($row->id).'/'.base64_encode(0)?>" title="Tidak Hadir"><i class="fas fa-stopwatch"></i></a>
																			</td>
																			<?php
																		}
																		else
																		{
																			?>
																			<td align="center" width="8%">
																				<a class="btn btn-sm btn-success" onclick="confirm('Apakah anda yakin peserta atas nama <?=$row->eksternal_nama?> hadir?');" href="<?=site_url().'espj/transaksi/pengajuan_kehadiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($row->id).'/'.base64_encode(1)?>" title="Hadir"><i class="fa fa-check-circle"></i></a>
																				<button class="btn btn-sm btn-warning ubah-anggaran" id="<?=$row->id?>" title="Ubah Anggaran"><i class="fa fa-exchange"></i></button>
																			</td>
																			<?php
																		}
																	}
																}
																?>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
												<table class="table table-sm table-bordered table-hover mt-2 mb-0" id="datatable3" width="100%">
													<thead>
														<tr style="background: antiquewhite;">
															<td align="center"colspan="7" class="fw800"><i class="fa fa-times-circle fcred"></i> BELUM VERIFIKASI SPD</td>
														</tr>
														<tr style="background: aliceblue;">
															<td align="center" colspan="2">No.</td>
															<td align="center">Nama</td>
															<td align="center">NIP</td>
															<td align="center">Jabatan</td>
															<td align="center">Pangkat/Golongan</td>
															<td align="center">Satuan Kerja/Instansi</td>
														</tr>
													</thead>
													<tbody>
														<?php
														if (!$detail_pelaksana_waiting)
														{
															$no = 1;
														}
														foreach ($detail_pelaksana_waiting2 as $row)
														{
															// CHECK DOUBLE PENUGASAN
														// $penugasan_block  = $this->spj_model->cek_double_penugasan1_block($detail->start_date, $detail->end_date, $internal_id, $row->auditor_id);
														// $penugasan_double = $this->spj_model->cek_double_penugasan($detail->start_date, $detail->end_date, $internal_id, $row->auditor_id);

															if ($penugasan_block)
															{
																$class_tr    = 'alert-danger square-indicator show-double';
																$show_double = true;
															}
															else
															{
																if ($penugasan_double)
																{
																	$class_tr    = 'alert-warning square-indicator show-double';
																	$show_double = true;
																}
																else
																{
																	$class_tr    = '';
																	$show_double = false;
																}
															}
															?>
															<tr>
																<td align="center" width="1%"><?=$no++?></td>
																<td align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
																<td><?php if ($show_double == true) { echo '<span class="'.$class_tr.'" id="'.$row->auditor_id.'" title="Lihat Kegiatan Lain"></span>'; }?> <?=$row->eksternal_nama?></td>
																<td><?php if (trim($row->eksternal_nip) != '') { echo $row->eksternal_nip; } else { echo "-"; }?></td>
																<td><?=$row->eksternal_jabatan?></td>
																<td><?php if (trim($row->eksternal_panggol) != '') { echo $row->eksternal_panggol; } else { echo "-"; }?></td>
																<td><?=$row->eksternal_instansi?></td>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
											</div>
											<div class="tab-pane fade" id="spdnonactive" role="tabpanel" aria-labelledby="spdnonactive-tab" style="overflow:auto;">
												<table class="table table-sm table-bordered table-hover mt-2 mb-0" id="datatable4" width="100%">
													<thead>
														<tr style="background: antiquewhite;">
															<td align="center"colspan="8" class="fw800"><i class="fa fa-warning fcorange"></i> ANGGARAN ITJEN - NON PERJADIN / NON ANGGARAN ITJEN / TANPA ANGGARAN</td>
														</tr>
														<tr style="background: aliceblue;">
															<td align="center" colspan="2">No.</td>
															<td align="center">Nama</td>
															<td align="center">NIP</td>
															<td align="center">Jabatan</td>
															<td align="center">Pangkat/Golongan</td>
															<td align="center">Satuan Kerja/Instansi</td>
															<?php
															if ($this->auth->role_id() != 20) 
															{
																if ($header->status == 0 || $header->status == 4 || $header->status == 2 && $akses_ppk || $header->status == 7 && $akses_ppk)
																{
																	?>
																	<td align="center" width="1%"></td>
																	<?php
																}
															}
															?>
														</tr>
													</thead>
													<tbody>
														<?php
														$no = 1;
														foreach ($detail_pelaksana_non as $row)
														{
															if ($row->hadir == 0)
															{
																$textdecor = 'text-decoration: line-through;color:red;';
															}
															else
															{
																$textdecor = '';
															}

															// CHECK DOUBLE PENUGASAN
														// $penugasan_block  = $this->spj_model->cek_double_penugasan1_block($detail->start_date, $detail->end_date, $internal_id, $row->auditor_id);
														// $penugasan_double = $this->spj_model->cek_double_penugasan($detail->start_date, $detail->end_date, $internal_id, $row->auditor_id);

															if ($penugasan_block)
															{
																$class_tr    = 'alert-danger square-indicator show-double';
																$show_double = true;
															}
															else
															{
																if ($penugasan_double)
																{
																	$class_tr    = 'alert-warning square-indicator show-double';
																	$show_double = true;
																}
																else
																{
																	$class_tr    = '';
																	$show_double = false;
																}
															}
															?>
															<tr>
																<td align="center" width="1%" style="<?=$textdecor?>"><?=$no++?></td>
																<td align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
																<td style="<?=$textdecor?>"><?php if ($show_double == true) { echo '<span class="'.$class_tr.'" id="'.$row->auditor_id.'" title="Lihat Kegiatan Lain"></span>'; }?> <?=$row->eksternal_nama?></td>
																<td style="<?=$textdecor?>"><?php if (trim($row->eksternal_nip) != '') { echo $row->eksternal_nip; } else { echo "-"; }?></td>
																<td style="<?=$textdecor?>"><?=$row->eksternal_jabatan?></td>
																<td style="<?=$textdecor?>"><?php if (trim($row->eksternal_panggol) != '') { echo $row->eksternal_panggol; } else { echo "-"; }?></td>
																<td style="<?=$textdecor?>"><?=$row->eksternal_instansi?></td>
																<?php
																if ($this->auth->role_id() != 20) 
																{
																	if ($header->status == 0 || $header->status == 4 || $header->status == 2 && $akses_ppk || $header->status == 7 && $akses_ppk)
																	{
																		if ($row->hadir == 1)
																		{
																			?>
																			<td align="center" width="5%">
																				<!-- <a class="btn btn-sm btn-success" href="<?=site_url().'espj/transaksi/pengajuan_detail/'.base64_encode($internal_id).'/'.base64_encode('SINGLE-ADD').'/'.base64_encode($spj_id).'/?idp='.$row->id?>" title="Tambah Pengajuan SPJ"><i class="fa fa-plus-circle"></i></a> -->
																				<a class="btn btn-sm btn-danger" onclick="confirm('Apakah anda yakin peserta atas nama <?=$row->eksternal_nama?> tidak bisa hadir?');" href="<?=site_url().'espj/transaksi/pengajuan_kehadiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($row->id).'/'.base64_encode(0)?>" title="Tidak Hadir"><i class="fas fa-stopwatch"></i></a>
																			</td>
																			<?php
																		}
																		else
																		{
																			?>
																			<td align="center">
																				<a class="btn btn-sm btn-success" onclick="confirm('Apakah anda yakin peserta atas nama <?=$row->eksternal_nama?> hadir?');" href="<?=site_url().'espj/transaksi/pengajuan_kehadiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($row->id).'/'.base64_encode(1)?>" title="Hadir"><i class="fa fa-check-circle"></i></a>
																			</td>
																			<?php
																		}
																	}
																}
																?>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
											</div>
											<?php
											if ($this->auth->user_id() == 582)
											{
												?>
												<div class="tab-pane fade" id="spdabsensi" role="tabpanel" aria-labelledby="spdabsensi-tab" style="overflow:auto;">
													<div class="card box-border mb-0">
														<div class="card-header" id="heading-tanggal" style="padding: 13px;">
															<div class="row m-0">
																<div class="col-sm-9" style="align-self: center;">
																	<button class="btn btn-link collapsed pd0 fs14" id="<?=$detail->start_date?>" type="button" data-toggle="collapse" data-target="#collapse-tanggal" aria-expanded="true" aria-controls="collapse-tanggal" style="text-align: left;width: -webkit-fill-available;">
																		<p class="m-0">
																			<img id="loading-tanggal" class="mb-1" src="<?php echo base_url(); ?>loading.gif" style="display: none;"> <b id="title">Daftar Hadir Hari <?=tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);?></b>
																		</p>
																	</button>
																</div>
																<div class="col-sm-3" style="display: flex;">
																	<button type="button" value="add" name="add" id="add" class="btn btn-default btn-sm mr-2" title="Tambah Peserta"><i class="fa fa-plus"></i></button>
																	<input type="hidden" id="value_tanggal" value="<?=$detail->start_date?>">
																	<select class="form-control form-control-sm" name="tanggal_kegiatan" id="tanggal_kegiatan">
																		<?php
																		for ($i=0; $i < COUNT($result_tanggal); $i++)
																		{
																			?>
																			<option value="<?=$result_tanggal[$i]?>"><?=tanggal_indo(date('Y-m-d', strtotime($result_tanggal[$i])), true);?></option>
																			<?php
																		}
																		?>
																	</select>
																</div>
															</div>
														</div>

														<div id="collapse-tanggal" class="collapse show" aria-labelledby="heading-tanggal" data-parent="#tanggal">
															<div class="card-body" style="overflow: auto;min-height: 800px;">
																<div id="content-absensi" style="text-align: -webkit-center;"></div>
															</div>
														</div>
													</div>
												</div>
												<?php
											}
											?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title ffSystemUi fs16 fw400 mt-1"><i class="fa fa-info mr-1 fcred"></i> #Referensi Pengajuan Lainnya</h3>
					</div>
					<div class="card-body p-0 fs14" style="overflow: auto;">
						<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
							<li class="nav-item fs14">
								<a class="nav-link fcgrey active" id="custom-tabs-narsum-tab" data-toggle="pill" href="#custom-tabs-narsum" role="tab" aria-controls="custom-tabs-narsum" aria-selected="true">Honorarium Narasumber</a>
							</li>
							<li class="nav-item fs14">
								<a class="nav-link fcgrey" id="custom-tabs-pmeeting-tab" data-toggle="pill" href="#custom-tabs-pmeeting" role="tab" aria-controls="custom-tabs-pmeeting" aria-selected="false">Paket Meeting</a>
							</li>
							<li class="nav-item fs14">
								<a class="nav-link fcgrey" id="custom-tabs-nonperjadin-tab" data-toggle="pill" href="#custom-tabs-nonperjadin" role="tab" aria-controls="custom-tabs-nonperjadin" aria-selected="false">Non Perjadin</a>
							</li>
						</ul>
						<div class="tab-content" id="custom-tabs-four-tabContent">
							<div class="tab-pane fade pt-2 pb-3 show active" id="custom-tabs-narsum" role="tabpanel" aria-labelledby="custom-tabs-peserta-tab" style="padding:1.25rem;">
								<div id="honor-narasum-content"></div>
							</div>
							<div class="tab-pane fade pt-2 pb-3" id="custom-tabs-pmeeting" role="tabpanel" aria-labelledby="custom-tabs-pmeeting-tab" style="padding:1.25rem;">
								<div id="paket-meeting-content"></div>
							</div>
							<div class="tab-pane fade pt-2 pb-3" id="custom-tabs-nonperjadin" role="tabpanel" aria-labelledby="custom-tabs-nonperjadin-tab" style="padding:1.25rem;">
								<div id="nonperjadin-content"></div>
							</div>
						</div>
					</div>
				</div>

				<!-- EBMN -->
				<?php
				if ($bmn) {
					?>
					<div class="card border shadow-none">
						<div class="card-header">
							<h3 class="card-title ffSystemUi fs16 fw400 mt-1"><i class="fa fa-info mr-1 fcred"></i> #Referensi Pengajuan Peminjaman Aset</h3>
						</div>
						<div class="card-body p-0 fs14" style="overflow: auto;">
							<?php
							foreach ($bmn as $row_bmn) 
							{
								$this->db->select("*", false);
								$this->db->from("z_bmn_peminjaman");
								$this->db->where("deleted", 0);
								$this->db->where("kode_pengajuan", $row_bmn->kode_pengajuan);
								$this->db->order_by("tanggal_peminjaman","ASC");
								$result_rinci = $this->db->get()->result();
						
								if ($row_bmn->tanggal_pengembalian == null) 
								{
									$tanggal_pengembalian = '-';
									$jumlah_hari          = '-';
								}
								else
								{
									$tanggal_pengembalian = tanggal($row_bmn->tanggal_pengembalian);
						
									$awal         = new DateTime($row_bmn->tanggal_peminjaman);
									$akhir        = new DateTime($row_bmn->tanggal_pengembalian);
									$interval     = $awal->diff($akhir);
									$jumlah_hari  = ($interval->days + 1)." Hari";
								}
						
								if ($row_bmn->metode == 1) 
								{
									$metode = 'Pemakaian';
								}
								else
								{
									$metode = 'Peminjaman';
								}
								?>
								<div class="card card-border-hover mb-0 border-0 shadow-none" style="overflow:auto;">
									<div class="card-body p-2">
										<div class="row">
											<div class="col-sm-12 mb-0">
												<table class="table table-sm table-bordered m-0">
													<tr class="fw800">
														<td class="tvalign tborder">Peminjam</td>
														<td class="tvalign tborder">NIP Peminjam</td>
														<td class="tvalign tborder">Jabatan Peminjam</td>
														<td class="tvalign tborder" align="center">Metode</td>
														<td class="tvalign tborder" align="center">Jumlah Unit</td>
													</tr>
													<tr>
													<!-- <tr data-toggle="collapse" data-target="#tr-<?=$row_bmn->id?>" aria-expanded="false" aria-controls="tr-<?=$row_bmn->id?>" class="accordion-toggle"> -->
														<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$row_bmn->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$row_bmn->pegawai_nama?></b></td>
														<td class="tvalign"><?=$result_rinci[0]->pegawai_nip?></td>
														<td class="tvalign"><?=$result_rinci[0]->pegawai_jabatan?></td>
														<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
														<td class="tvalign" align="center"><?=COUNT($result_rinci)?> Unit</td>
													</tr>
												</table>
											</div>
											<div class="col-sm-12 accordian-body" id="tr-<?=$row_bmn->id?>" data-parent="#verifikasi-content">
												<table class="table table-sm table-bordered m-0">
													<tr class="fcprimary fw800" style="background: aliceblue;">
														<td class="tvalign" colspan="10" align="center">Daftar Unit Yang Dipinjam / Dipakai</td>
													</tr>
													<tr>
														<th>Gambar</th>
														<th>Kode</th>
														<th>NUP</th>
														<th>Nama Unit</th>
														<th>Merek</th>
														<th>
															<?php
															if ($result_rinci[0]->aset_kategori == 3) {
																echo 'No Polisi';
															} else {
																echo 'Tahun Perolehan';
															}
															?>
														</th>
														<th>Tanggal Peminjaman</th>
														<th>Tanggal Pengembalian</th>
														<th>Tanggal Pengambilan</th>
														<th>Status</th>
													</tr>
													<?php
													foreach ($result_rinci as $row_bmn_rinci) 
													{
														$status_ebmn   = Modules::run('ebmn/ebmn/get_status', $row_bmn_rinci->pengajuan_status);
														$aset          = Modules::run('ebmn/ebmn/get_aset', $row_bmn_rinci->aset_kategori, $row_bmn_rinci->aset_id);
														$aset_image    = $this->bmn_model->get_aset_image_list($row_bmn_rinci->aset_kategori, $row_bmn_rinci->aset_id);
														$cek_duplicate = $this->bmn_peminjaman_model->check_duplicate($row_bmn_rinci->id, $row_bmn_rinci->aset_kategori, $row_bmn_rinci->aset_id, $row_bmn_rinci->tanggal_peminjaman, $row_bmn_rinci->tanggal_pengembalian);
														$cek_penugasan = $this->bmn_model->get_penugasan($row_bmn_rinci->internal_id);
														?>
														<tr class="<?php if ($cek_duplicate) { echo 'alert-box text-white'; } ?>" <?php if ($cek_duplicate) { echo 'data-toggle="collapse" data-target="#tr-header-'.$row_bmn_rinci->id.'" aria-expanded="false" aria-controls="tr-header-'.$row_bmn_rinci->id.'" class="accordion-toggle"'; } ?>>
															<td width="1%" class="tvalign open-detail-bmn" id="<?=$row_bmn_rinci->aset_id?>:<?=$row_bmn_rinci->aset_kategori?>" title="Klik untuk melihat sekilas" align="center">
																<?php
																if ($aset_image) {
																	?>
																	<img class="pic-1" src="<?php echo base_url().'uploads/lampiran/ebmn/master/'.$aset_image[0]->file_pendukung?>">
																	<?php
																} else {
																	?>
																	<img class="pic-1" src="<?=base_url().'uploads/icon/noimage placeholder.png'?>">
																	<?php
																}
																?>
															</td>
															<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
															<td width="2%" class="tvalign"><?=$aset->nup?></td>
															<td width="15%" class="tvalign"><?=$aset->nama_barang?></td>
															<td width="15%" class="tvalign"><?=$aset->merk?></td>
															<td width="10%" class="tvalign" align="center">
																<?php
																if ($row_bmn_rinci->aset_kategori == 3) {
																	echo $aset->no_polisi;
																} else {
																	echo date('Y', strtotime($aset->tanggal_perolehan));
																}
																?>
															</td>
															<td width="10%" class="tvalign" align="center"><?=tanggal($row_bmn_rinci->tanggal_peminjaman)?></td>
															<td width="10%" class="tvalign" align="center"><?=tanggal($row_bmn_rinci->tanggal_pengembalian)?></td>
															<td width="10%" class="tvalign" align="center"><?=tanggal($row_bmn_rinci->tanggal_pengambilan)?></td>
															<td width="10%" class="tvalign" align="center"><?=$status_ebmn?></td>
														</tr>
														<?php
													}
													?>
												</table>
											</div>
										</div>
									</div>
								</div>
								<?php
							}
							?>
						</div>
					</div>
					<?php
				}
				?>
			</div>
			<div class="col-sm-3">
				<div class="row">
					<div class="col-sm-12">
						<span class="fw800 fs14"><i class="fa fa-location-arrow fcgreen mr-1 fs12"></i> Status SPJ</span>
						<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
							<span class="fw800" style="color: <?=$status_color?>;font-family: 'Source Sans Pro';text-align: -webkit-center;;font-size: 20px;"><?=$status?></span>
						</div>
					</div>
					<?php
					if ($header->status == 2 || $header->status == 7)
					{
						?>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-dot-circle fcgreen mr-1 fs12"></i> Status Verifikasi</span>
							<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
								<?=$status_verifikasi?>
							</div>
						</div>
						<?php
					}
					?>

					<div class="col-sm-12">
						<div class="row">
							<input type="hidden" name="spj_id" value="<?=$spj_id?>">
							<input type="hidden" name="internal_id" value="<?=$internal_id?>">
							<?php
							if ($this->auth->role_id() != 20) 
							{
								if ($header->status == 0 || $header->status == 4)
								{
									?>
									<div class="col-sm-12">
										<div class="mb-2 fs14 p-2" style="display: flex;border: 1px dashed green;border-radius: 5px;">
											<input type="checkbox" name="setuju" value="1" class="form-control mr-2" required style="width: 25px;cursor: pointer;margin-top: -7px;"> Saya telah mengisi data tersebut dengan benar dan sesuai dengan kondisi riil.
										</div>
									</div>
									<div class="col-sm-6">
										<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-success btn-block alert-success mb-2 fw800" type="submit" value="kirim" name="kirim" <?php if ($detail_pelaksana_ttd || COUNT($detail_pelaksana_waiting3) != 0) { echo "disabled"; } ?>>Kirim & Ajukan</button>
									</div>
									<div class="col-sm-6">
										<a href="<?=site_url()?>espj/transaksi/pengajuan" class="btn btn-sm btn-secondary btn-block mb-2 fw800">Batal</a>
									</div>
									<?php
									if ($akses_ppk || $this->auth->user_id() == 582) {
										?>
										<div class="col-sm-12">
											<button onclick="return confirm('Apakah anda yakin data pengajuan akan dihapus?');" class="btn btn-sm btn-danger btn-block mb-2 fw800" type="submit" value="hapus_pengajuan" name="hapus_pengajuan"><i class="fa fa-warning mr-2"></i>Hapus Pengajuan</button>
										</div>
										<?php
									}
									?>
									<?php
								}
								else if ($header->status == 1)
								{
									if ($akses_ppk)
									{
										?>
										<div class="col-sm-6">
											<button onclick="return confirm('Apakah anda yakin akan menerima pengajuan ini?');" class="btn btn-sm btn-primary btn-block alert-primary mb-2 fw800" type="submit" value="terima" name="terima">Terima</button>
										</div>
										<div class="col-sm-6">
											<button class="btn btn-sm btn-danger btn-block mb-2 fw800" type="button" data-toggle="modal" data-target="#modal-tolak">Kembalikan</button>
										</div>
										<?php
									}
								}
								else if ($header->status == 2 || $header->status == 7)
								{
									if ($akses_ppk)
									{
										if ($this->auth->role_id() == 13 || $this->auth->role_id() == 15 || $this->auth->user_id() == 156)
										{
											?>
											<div class="col-sm-12">
												<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 fw800" type="submit" value="verifikasi" name="verifikasi">Simpan Verifikasi</button>
											</div>
											<div class="col-sm-12">
												<button onclick="return confirm('Apakah anda yakin akan memproses pembayaran?');" class="btn btn-sm btn-success btn-block alert-success mb-2 fw800" type="submit" value="kirim_verifikasi" name="kirim_verifikasi" <?php if ($detail_pelaksana_ttd || COUNT($detail_pelaksana_waiting3) != 0 || !$verifikasi_spj) { echo "disabled"; } ?>>Proses Pembayaran Ke Bendahara</button>
											</div>
											<div class="col-sm-12">
												<button class="btn btn-sm btn-danger btn-block mb-2 fw800" type="button" data-toggle="modal" data-target="#modal-tolak">Kembalikan</button>
											</div>
											<?php
										}
									}
								}
								else if ($header->status == 3)
								{
									if ($akses_bendahara)
									{
										?>
										<div class="col-sm-12">
											<button onclick="return confirm('Apakah anda yakin akan memproses pembayaran pengajuan ini?');" class="btn btn-sm btn-primary btn-block alert-primary mb-2 fw800" type="submit" value="proses_pembayaran" name="proses_pembayaran">Proses Pembayaran</button>
										</div>
										<?php
									}
								}
								else if ($header->status == 5)
								{
									if ($akses_bendahara)
									{
										?>
										<!-- <div class="col-sm-12">
											<button class="btn btn-sm btn-default btn-block fw800 export-cms-bri" type="button"><i class="fa fa-file-excel-o mr-1"></i>Export Bahan CMS BRI</button>
										</div> -->
										<div class="col-sm-12">
											<button class="btn btn-sm btn-default btn-block fw800 export-cms-bri2" type="button"><i class="fa fa-file-excel-o mr-1"></i>Export Bahan CMS BRI</button>
										</div>
										<div class="col-sm-12">
											<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 mt-2 fw800" type="submit" value="simpan_pembayaran" name="simpan_pembayaran">Simpan Perubahan</button>
										</div>
										<div class="col-sm-12">
											<button onclick="return confirm('Apakah semua SPJ telah dibayar?');" class="btn btn-sm btn-success btn-block alert-success mb-2 fw800" type="submit" value="pembayaran" name="pembayaran">Selesaikan Pembayaran</button>
										</div>
										<div class="col-sm-12">
											<button class="btn btn-sm btn-danger btn-block mb-2 fw800" type="button" data-toggle="modal" data-target="#modal-tolak-bendahara">Kembalikan Ke PPK</button>
										</div>
										<?php
									}
									else if ($this->auth->role_id() == 5 || $this->auth->role_id() == 14)
									{
										?>
										<div class="col-sm-12">
											<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 mt-2 fw800" type="submit" value="simpan_pembayaran" name="simpan_pembayaran">Simpan Perubahan</button>
										</div>
										<?php
									}
								}
								else if ($header->status == 6)
								{
									if ($akses_bendahara)
									{
										?>
										<div class="col-sm-12">
											<button onclick="return confirm('Apakah anda yakin akan membuka kembali proses pembayaran?')" class="btn btn-sm btn-danger btn-block mb-2 mt-2 fw800" type="submit" value="buka_pembayaran" name="buka_pembayaran"><i class="fa fa-ban mr-1"></i>Buka Kembali Pembayaran</button>
										</div>
										<?php
									}
								}
							}
							?>
						</div>
					</div>

					<?php
					if ($this->auth->role_id() == 20) 
					{
						if ($lampiran_spby)
						{
							?>
							<div class="col-sm-12">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Lampiran SPBy</span>
								<table class="table table-sm table-bordered fs14 mb-0">
									<?php
									foreach ($lampiran_spby as $row_spby)
									{
										?>
										<tr>
											<td>
												<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_spby->file_pendukung?>" target="_blank" style="overflow-wrap: anywhere;">
													<?=$row_spby->file_pendukung?>
													<?php
													if (trim($row_spby->keterangan) != '')
													{
														echo '<span class="fcgrey">(<i>'.$row_spby->keterangan.'</i>)</span>';
													}
													?>
												</a>
											</td>
										</tr>
										<?php
									}
									?>
								</table>
							</div>
							<?php
						}
					}
					else
					{
						if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 156)
						{
							?>
							<div class="col-sm-12 mb-2">
								<span class="fw800 fs14"><i class="fa fa-bank fcgreen mr-1 fs12"></i> Pembebanan Realisasi Biaya</span>
								<?= form_dropdown('realisasi_satker_id', $list_satker, set_value('realisasi_satker_id', isset($default['realisasi_satker_id']) ? $default['realisasi_satker_id'] : $header->realisasi_satker_id), '', "id='realisasi_satker_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
							</div>
							<!-- <div class="col-sm-12">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Surat Perintah Bayar</span>
								<div class="input-group input-group-sm">
									<input type="text" name="nomor_spby" id="nomor_spby" value="<?=$header->spby?>" placeholder="Masukan nomor SPBy" class="form-control">
									<span class="input-group-append">
										<button type="button" class="btn btn-default btn-flat upload-spby" title="Upload Dokumen SPBy"><i class="fas fa-upload"></i></button>
										<button type="button" name="simpan_spby" value="submit" class="btn btn-info btn-flat simpan-spby">Simpan SPBy</button>
									</span>
								</div>
							</div>
							<?php
							if ($lampiran_spby)
							{
								?>
								<div class="col-sm-12">
									<table class="table table-sm table-bordered fs14 mb-0">
										<?php
										foreach ($lampiran_spby as $row_spby)
										{
											?>
											<tr>
												<td>
													<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_spby->file_pendukung?>" target="_blank" style="overflow-wrap: anywhere;">
														<?=$row_spby->file_pendukung?>
														<?php
														if (trim($row_spby->keterangan) != '')
														{
															echo '<span class="fcgrey">(<i>'.$row_spby->keterangan.'</i>)</span>';
														}
														?>
													</a>
													<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_bukti/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($row_spby->id)?>" class="ml-2" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti SPBy"><i class="fa fa-trash fcred"></i></a>
												</td>
											</tr>
											<?php
										}
										?>
									</table>
								</div>
								<?php
							}
							?> -->
							<div class="col-sm-12">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Surat Perintah Bayar (SPBy)</span>
								<div id="spby-content"></div>
								<button type="button" class="btn btn-default btn-sm btn-block mt-2 manage-spby">Kelola SPBy</button>
							</div>
							<div class="col-sm-12 mt-2">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Surat Perintah Pencairan Dana (SP2D)</span>
								<div id="sp2d-content"></div>
								<button type="button" class="btn btn-default btn-sm btn-block mt-2 manage-sp2d">Kelola SP2D</button>
							</div>
							<div class="col-sm-12 mt-2">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Surat Permintaan Pembayaran (SPP)</span>
								<div id="spp-content"></div>
								<button type="button" class="btn btn-default btn-sm btn-block mt-2 manage-spp">Kelola SPP</button>
							</div>
							<div class="col-sm-12 mt-2">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Surat Perintah Membayar (SPM)</span>
								<div id="spm-content"></div>
								<button type="button" class="btn btn-default btn-sm btn-block mt-2 manage-spm">Kelola SPM</button>
							</div>
							<?php
						}
					}
					?>
					<div class="col-sm-12 mt-2">
						<span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
						<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;display: flow-root;">
							<span class="fcgrey fs14 float-left">Transportasi</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($ttransportasi)?></span>
							<br>
							<span class="fcgrey fs14 float-left">Uang Harian</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($tharian)?></span>
							<br>
							<span class="fcgrey fs14 float-left">Biaya Penginapan</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($tpenginapan)?></span>
							<br>
							<span class="fcgrey fs14 float-left">Uang Representasi</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($trepresentasi)?></span>
						</div>
						<div class="card p-2 mb-2" style="border: 1px dashed green;background: aliceblue;box-shadow: none;">
							<span class="fcgreen" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b class="float-right"><?=rupiah2($ttransportasi + $tharian + $tpenginapan + $trepresentasi)?></b></span>
						</div>
					</div>
					
					<div class="col-sm-12">
						<span class="fw800 fs14"><i class="fa fa-file-alt fcgreen mr-1 fs12"></i> Bukti Dukung Pembayaran</span>
						<?php
						if ($lampiran_pembayaran || $lampiran_kuitansi || $lampiran_pajak) {
							echo '<ul class="products-list ul-attachment">';
							foreach ($lampiran_pembayaran as $row) {
								?>
								<li class="item item-attachment fs14">
									<div class="product-img item-attachment-label"><?=strtoupper(strtolower($row->file_tipe))?></div>
									<div class="product-info item-attachment-info" id="product-info">
										<a href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
										<br>
										<span class="item-attachment-time">
											<?=$row->kategori?>
											<?php
											if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
												?>
												<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_bukti/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
												<?php
											}
											?>
										</span>
									</div>
								</li>
								<?php
							}
							foreach ($lampiran_kuitansi as $row) {
								?>
								<li class="item item-attachment fs14">
									<div class="product-img item-attachment-label"><?=strtoupper(strtolower($row->file_tipe))?></div>
									<div class="product-info item-attachment-info" id="product-info">
										<a href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
										<br>
										<span class="item-attachment-time">
											<?=$row->kategori?>
											<?php
											if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
												?>
												<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_bukti/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
												<?php
											}
											?>
										</span>
									</div>
								</li>
								<?php
							}
							foreach ($lampiran_pajak as $row) {
								?>
								<li class="item item-attachment fs14">
									<div class="product-img item-attachment-label"><?=strtoupper(strtolower($row->file_tipe))?></div>
									<div class="product-info item-attachment-info" id="product-info">
										<a href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
										<br>
										<span class="item-attachment-time">
											<?=$row->kategori?>
											<?php
											if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
												?>
												<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_bukti/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
												<?php
											}
											?>
										</span>
									</div>
								</li>
								<?php
							}
							echo '</ul>';
						} else {
							?>
							<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2 border mb-2"><i class="fa fa-warning mr-2"></i>Belum ada lampiran</h6>
							<?php
						}
						?>
						<?php
						if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
							?>
							<div class="row mb-2">
								<div class="col-sm-4">
									<button type="button" class="btn btn-info btn-sm bukti-keuangan" id="PEMBAYARAN SPJ"><i class="fa fa-upload"></i><br>Upload Bukti Pembayaran</button>
								</div>
								<div class="col-sm-4">
									<button type="button" class="btn btn-info btn-sm bukti-keuangan" id="KUITANSI SPJ"><i class="fa fa-upload"></i><br>Upload Bukti Kuitansi</button>
								</div>
								<div class="col-sm-4">
									<button type="button" class="btn btn-info btn-sm bukti-keuangan" id="BUKTI PAJAK"><i class="fa fa-upload"></i><br>Upload Bukti Potong Pajak</button>
								</div>
							</div>
							<?php
						}
						?>
					</div>
					<?php echo form_close() ?>
					<?php
					if ($this->auth->user_id() == 582) {
						?>
						<?php echo form_open($this->uri->uri_string(), 'id="form-mak" class="form-horizontal form-validation" '); ?>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-money fcgreen mr-1 fs12"></i> Pemetaan Kode Anggaran</span>
							<?php
							if ($this->auth->user_id() == 1 || $akses_ppk && $this->auth->role_id() == 13 || $akses_bendahara) {
								?>
								<button type="button" class="btn btn-sm btn-default float-right add-anggaran" title="Tambah Pemetaan Anggaran"><i class="fa fa-plus"></i> Tambah</button>
								<?php
							}
							?>
							<div id="space-mak" class="mb-2">
								<?php
								if ($spj_realisasi) {
									foreach ($spj_realisasi as $row_realisasi) {
										?>
										<div class="card p-2 mt-2 mb-0 shadow-none border">
											<input type="hidden" name="id_realisasi[]" value="<?=$row_realisasi->id?>">
											<input type="hidden" name="kode_sts_history[]" id="kode_sts_history_<?=$row_realisasi->id?>" value="<?=$row_realisasi->kode_sts_history?>">
											<div class="form-group mb-2">
												<?= form_dropdown('kode_kegiatan[]', $list_kegiatan, set_value('kode_kegiatan', isset($default['kode_kegiatan']) ? $default['kode_kegiatan'] : $row_realisasi->kode_kegiatan), '', "id='kode_kegiatan_$row_realisasi->id' class='kode_kegiatan form-control form-control-sm select2' required disabled") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_output[]', $list_output, set_value('kode_output', isset($default['kode_output']) ? $default['kode_output'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output), '', "id='kode_output_$row_realisasi->id' class='kode_output form-control form-control-sm select2' required disabled") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_suboutput[]', $list_suboutput, set_value('kode_suboutput', isset($default['kode_suboutput']) ? $default['kode_suboutput'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output.'.'.$row_realisasi->kode_suboutput), '', "id='kode_suboutput_$row_realisasi->id' class='kode_suboutput form-control form-control-sm select2' required disabled") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_komponen[]', $list_komponen, set_value('kode_komponen', isset($default['kode_komponen']) ? $default['kode_komponen'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output.'.'.$row_realisasi->kode_suboutput.'.'.$row_realisasi->kode_komponen), '', "id='kode_komponen_$row_realisasi->id' class='kode_komponen form-control form-control-sm select2' required disabled") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_subkomponen[]', $list_subkomponen, set_value('kode_subkomponen', isset($default['kode_subkomponen']) ? $default['kode_subkomponen'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output.'.'.$row_realisasi->kode_suboutput.'.'.$row_realisasi->kode_komponen.'.'.$row_realisasi->kode_subkomponen), '', "id='kode_subkomponen_$row_realisasi->id' class='kode_subkomponen form-control form-control-sm select2' required") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_akun[]', $list_akuns, set_value('kode_akun', isset($default['kode_akun']) ? $default['kode_akun'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output.'.'.$row_realisasi->kode_suboutput.'.'.$row_realisasi->kode_komponen.'.'.$row_realisasi->kode_subkomponen.'.'.$row_realisasi->kode_akun), '', "id='kode_akun_$row_realisasi->id' class='kode_akun form-control form-control-sm select2' required") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_item[]', $list_item, set_value('kode_item', isset($default['kode_item']) ? $default['kode_item'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output.'.'.$row_realisasi->kode_suboutput.'.'.$row_realisasi->kode_komponen.'.'.$row_realisasi->kode_subkomponen.'.'.$row_realisasi->kode_akun.'.'.$row_realisasi->kode_item), '', "id='kode_item_$row_realisasi->id' class='kode_item form-control form-control-sm select2' required") ?>
											</div>
											<div class="form-group row mb-0">
												<label class="col-sm-4 mt-1 fs14">Nilai Realisasi</label>
												<?php
												if ($this->auth->user_id() == 1 || $akses_ppk && $this->auth->role_id() == 13 || $akses_bendahara) {
													?>
													<div class="col-sm-6">
														<input type="text" alt="integer" name="nilai[]" class="form-control form-control-sm text-right nilai-realisasi" value="<?=$row_realisasi->nilai * 1?>" placeholder="Nilai Realisasi" required/>
													</div>
													<div class="col-sm-2">
														<button type="button" class="btn btn-sm btn-block btn-danger remove-anggaran" title="Hapus Pemetaan Anggaran"><i class="fa fa-trash"></i></button>
													</div>
													<?php
												} else {
													?>
													<div class="col-sm-8">
														<input type="text" alt="integer" name="nilai[]" class="form-control form-control-sm text-right nilai-realisasi" value="<?=$row_realisasi->nilai * 1?>" placeholder="Nilai Realisasi" readonly required/>
													</div>
													<?php
												}
												?>

											</div>
										</div>
										<?php
									}
								} else {
									?>
									<div class="card p-2 mt-2 mb-0 shadow-none border">
										<input type="hidden" name="kode_sts_history[]" id="kode_sts_history_1" value="<?=$status_history->kode_sts_history?>">
										<div class="form-group mb-2">
											<?= form_dropdown('kode_kegiatan[]', $list_kegiatan, set_value('kode_kegiatan', isset($default['kode_kegiatan']) ? $default['kode_kegiatan'] : ''), '', "id='kode_kegiatan_1' class='kode_kegiatan form-control form-control-sm select2' required disabled") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_output[]', $list_output, set_value('kode_output', isset($default['kode_output']) ? $default['kode_output'] : ''), '', "id='kode_output_1' class='kode_output form-control form-control-sm select2' required disabled") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_suboutput[]', $list_suboutput, set_value('kode_suboutput', isset($default['kode_suboutput']) ? $default['kode_suboutput'] : ''), '', "id='kode_suboutput_1' class='kode_suboutput form-control form-control-sm select2' required disabled") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_komponen[]', $list_komponen, set_value('kode_komponen', isset($default['kode_komponen']) ? $default['kode_komponen'] : ''), '', "id='kode_komponen_1' class='kode_komponen form-control form-control-sm select2' required disabled") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_subkomponen[]', $list_subkomponen, set_value('kode_subkomponen', isset($default['kode_subkomponen']) ? $default['kode_subkomponen'] : ''), '', "id='kode_subkomponen_1' class='kode_subkomponen form-control form-control-sm select2' required") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_akun[]', $list_akuns, set_value('kode_akun', isset($default['kode_akun']) ? $default['kode_akun'] : ''), '', "id='kode_akun_1' class='kode_akun form-control form-control-sm select2' required") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_item[]', $list_item, set_value('kode_item', isset($default['kode_item']) ? $default['kode_item'] : ''), '', "id='kode_item_1' class='kode_item form-control form-control-sm select2' required") ?>
										</div>
										<div class="form-group row mb-0">
											<label class="col-sm-4 mt-1 fs14">Nilai Realisasi</label>
											<?php
											if ($this->auth->user_id() == 1 || $akses_ppk && $this->auth->role_id() == 13 || $akses_bendahara) {
												?>
												<div class="col-sm-6">
													<input type="text" alt="integer" name="nilai[]" class="form-control form-control-sm text-right nilai-realisasi" value="<?=$ttransportasi + $tharian + $tpenginapan + $trepresentasi?>" placeholder="Nilai Realisasi" required/>
												</div>
												<div class="col-sm-2">
													<button type="button" class="btn btn-sm btn-block btn-danger remove-anggaran" title="Hapus Pemetaan Anggaran"><i class="fa fa-trash"></i></button>
												</div>
												<?php
											} else {
												?>
												<div class="col-sm-8">
													<input type="text" alt="integer" name="nilai[]" class="form-control form-control-sm text-right nilai-realisasi" value="<?=$ttransportasi + $tharian + $tpenginapan + $trepresentasi?>" placeholder="Nilai Realisasi" readonly required/>
												</div>
												<?php
											}
											?>
										</div>
									</div>
									<?php
								}
								?>
							</div>
							<?php
							if ($this->auth->user_id() == 1 || $akses_ppk && $this->auth->role_id() == 13 || $akses_bendahara) {
								?>
								<input type="hidden" name="tahun" value="<?=$header->tahun_anggaran?>">
								<input type="hidden" name="kategori" value="PERJADIN">
								<input type="hidden" name="internal_id" value="<?=$internal_id?>">
								<input type="hidden" name="spj_id" value="<?=$spj_id?>">
								<button type="submit" name="simpan_mak" value="simpan_mak" class="btn btn-md btn-success btn-block mb-2 float-right form-mak-save"><i class="fa fa-check-circle"></i> Simpan Peta Anggaran <img class="dnone form-mak-loading" src="<?php echo base_url(); ?>loading.gif"></button>
								<?php
							}
							?>
						</div>
						<?php echo form_close() ?>
						<?php
					}
					?>
					<?php
					if ($detail)
					{
						?>
						<?php
						if ($detail_lokasi)
						{
							?>
							<div class="col-sm-12">
								<span class="fw800 fs14"><i class="fa fa-map-marker fcgreen mr-1"></i> Lokasi Kegiatan</span>
								<div class="card p-0 mt-1">
									<div id="map"></div>
									<div class="row p-2">
										<?php
										$no_lokasi = 1;
										foreach ($detail_lokasi as $row_lokasi)
										{
											if ($no_lokasi != 1)
											{
												?>
												<div class="col-sm-12">
													<hr class="hr-dash mt-1 mb-1">
												</div>
												<?php
											}
											?>
											<div class="col-sm-8">
												<span class="fs12"><?=$row_lokasi->lokasi_detail?></span>
											</div>
											<div class="col-sm-4" style="align-self: center;">
												<a href="https://www.google.com/maps/dir/?api=1&origin=-6.1750485,106.8223313&destination=<?=$row_lokasi->latitude?>,<?=$row_lokasi->longitude?>" class="btn btn-sm btn-default" target="_blank">Get Directions</a>
											</div>
											<?php
											$no_lokasi++;
										}
										?>
									</div>
								</div>
							</div>
							<?php
						}
						?>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-dot-circle-o fcgreen mr-1"></i> Nomor Surat Tugas</span>
							<div class="card p-2 mt-1 shadow-none border mb-2">
								<span class="fcgrey fs14"><a class="open-st fw400" style="cursor: pointer;color: green;"><?=$detail->nomor_st?></a></span>
							</div>
						</div>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-building-o fcgreen mr-1"></i> Satuan Kerja</span>
							<div class="card p-2 mt-1 shadow-none border mb-2">
								<span class="fcgrey fs14"><?=$detail->pelaksana?></span>
							</div>
						</div>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fas fa-tags fcgreen mr-1 fs12"></i> Tipe Penugasan</span>
							<div class="card p-2 mt-1 shadow-none border mb-2">
								<span class="fcgrey fs14"><?=$detail->tipe_pengawasan?> - <?=$detail->sub_tipe_pengawasan?></span>
							</div>
						</div>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1"></i> Rincian Kegiatan</span>
							<div class="card width-available box-border shadow-none mt-1 mb-2">
								<div class="card-header pd0">
									<div class="row m-0">
										<div class="col-sm-12">
											<button class="btn btn-link width-available pd0 fs14 content-list" type="button" style="text-align: left;">
												<div class="row mt-2">
													<div class="col-sm-12">
														<span class="fcgrey fw800">Tugas :</span>
														<span class="fcgrey fw200"><?=$detail->tugas?></span>
													</div>
												</div>
											</button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-bullseye fcgreen mr-1 fs12"></i> Status Laporan</span>
							<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
								<span class="fw800" style="color: <?=$status_laporan_color?>;font-family: 'Source Sans Pro';text-align-last: center;font-size: 20px;"><?=$status_laporan?></span>
							</div>
							<div class="card card-primary card-outline card-outline-tabs mt-1 fs14 mb-2" style="box-shadow: none;border: 2px solid #dee2e6;">
								<div class="card-header p-0 border-bottom-0">
									<ul class="nav nav-tabs" id="laporan-tab" role="tablist">
										<li class="nav-item">
											<a class="nav-link fcgrey active" id="laporan-tugas-tab" data-toggle="pill" href="#laporan-tugas" role="tab" aria-controls="laporan-tugas" aria-selected="true">Laporan Penugasan</a>
										</li>
										<li class="nav-item">
											<a class="nav-link fcgrey" id="laporan-pendukung-tab" data-toggle="pill" href="#laporan-pendukung" role="tab" aria-controls="laporan-pendukung" aria-selected="false">File Pendukung</a>
										</li>
									</ul>
								</div>
								<div class="card-body p-0 fs14 fcgrey">
									<div class="tab-content" id="laporan-tabContent">
										<div class="tab-pane fade show active" id="laporan-tugas" role="tabpanel" aria-labelledby="laporan-tugas-tab">
											<?php
											if ($detail_laporan)
											{
												?>
												<table class="table table-sm mb-0" style="word-break: break-all;">
													<tbody>
														<?php
														foreach ($detail_laporan as $row_laporan)
														{
															?>
															<tr>
																<td class="p-2">
																	<i class="ion-android-attach mr-1"></i><a href="<?=base_url().'uploads/lampiran/'.$row_laporan->file_pendukung?>" target="_blank"><?=$row_laporan->file_pendukung?> <?php if (trim($row_laporan->keterangan) != '') { ?><i class="fcgrey">(<?=$row_laporan->keterangan?>)</i><?php } ?></a>
																</td>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
												<?php
											}
											else
											{
												if ($detail_draft_laporan)
												{
													?>
													<table class="table table-sm mb-0" style="word-break: break-all;">
														<tbody>
															<?php
															foreach ($detail_draft_laporan as $row_draft_laporan)
															{
																?>
																<tr>
																	<td class="p-2">
																		<i class="ion-android-attach mr-1"></i><span class="badge badge-warning">DRAFT</span> <a href="<?=base_url().'uploads/lampiran/'.$row_draft_laporan->file_pendukung?>" target="_blank"><?=$row_draft_laporan->file_pendukung?> <?php if (trim($row_draft_laporan->keterangan) != '') { ?><i class="fcgrey">(<?=$row_draft_laporan->keterangan?>)</i><?php } ?></a>
																	</td>
																</tr>
																<?php
															}
															?>
														</tbody>
													</table>
													<?php
												}
												else
												{
													?>
													<center>
														<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> Laporan penugasan belum tersedia</h6>
													</center>
													<?php
												}
											}
											?>
										</div>
										<div class="tab-pane fade" id="laporan-pendukung" role="tabpanel" aria-labelledby="laporan-pendukung-tab">
											<?php
											if ($detail_pendukung)
											{
												?>
												<table class="table table-sm mb-0" style="word-break: break-all;">
													<tbody>
														<?php
														foreach ($detail_pendukung as $row_pendukung)
														{
															?>
															<tr>
																<td class="p-2">
																	<i class="ion-android-attach mr-1"></i><a href="<?=base_url().'uploads/lampiran/'.$row_pendukung->file_pendukung?>" target="_blank"><?=$row_pendukung->file_pendukung?> <?php if (trim($row_pendukung->keterangan) != '') { ?><i class="fcgrey">(<?=$row_pendukung->keterangan?>)</i><?php } ?></a>

																</td>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
												<?php
											}
											else
											{
												?>
												<center>
													<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> File pendukung belum tersedia</h6>
												</center>
												<?php
											}
											?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php
					}
					?>
					<div class="col-sm-12">
						<span class="fw800 fs14"><i class="fas fa-history fcgreen mr-1 fs12"></i> Histori Pengajuan SPJ</span>
						<div class="card p-0 mt-1 border shadow-none" style="max-height: 400px;overflow: auto;">
							<div class="container fs14 pd0">
								<?php
								if ($histori)
								{
									?>
									<div class="timeline">
										<?php
										foreach ($histori as $row_histori)
										{
											$exNama     = explode(' ', $row_histori->created_nama);
											$nama_awal  = $exNama[0];
											$nama_akhir = substr($exNama[1], 0, 1).''.substr($exNama[2], 0, 1).''.substr($exNama[3], 0, 1);
											?>
											<div class="entry">
												<div class="title mt-2">
													<h3 class="fcorange fw200"><i class="fa fa-clock mr-1"></i><?=tanggal($row_histori->created_on) ?> - <?=date('H:i', strtotime($row_histori->created_on))?></h3>
													<p class="fcgreen" title="<?=$row_histori->created_nama?>"><i class="ion-android-contact mr-1"></i><?=$nama_awal.' '.$nama_akhir?></p>
												</div>
												<div class="body mt-2">
													<p class="fcgrey" style="font-weight:200;"><?=$row_histori->keterangan?> <?php if($row_histori->catatan != '') { echo '<span class="fcorange">('.$row_histori->catatan.')</span>'; } ?></p>
												</div>
											</div>
											<?php
										}
										?>
									</div>
									<?php
								}
								else
								{
									?>
									<center>
										<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> Histori pengajuan belum tersedia</h6>
									</center>
									<?php
								}
								?>
							</div>
						</div>
					</div>

					<div class="col-sm-12">
						<div class="card shadow-none border direct-chat direct-chat-primary">
							<div class="card-header ui-sortable-handle py-2">
								<h3 class="card-title fs14 mt-1"><img id="loading-komentar" src="<?php echo base_url(); ?>loading.gif" style="display: none;"> List Komentar</h3>
								<div class="card-tools">
									<span data-toggle="tooltip" class="badge badge-primary" id="jumlah-komentar">0</span>
									<button type="button" class="btn btn-tool" data-card-widget="collapse">
										<i class="fas fa-minus"></i>
									</button>
									<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
									</button>
								</div>
							</div>
							<div class="card-body fs14">
								<div class="direct-chat-messages" id="content-komentar"></div>
							</div>
							<?php
							if ($this->auth->role_id() != 20) 
							{
								?>
								<div class="card-footer">
									<div class="input-group">
										<input type="text" id="message" name="message" placeholder="Masukan komentar anda disini ..." class="form-control form-control-sm">
										<span class="input-group-append">
											<button type="button" id="kirim-komentar" class="btn btn-sm btn-primary">Kirim</button>
										</span>
									</div>
								</div>
								<?php
							}
							?>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
</section>
<div class="modal fade" id="modal-tolak">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16">Alasan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control form-control-sm" name="catatan" rows="3" placeholder="Kosongkan jika tidak ada alasan penolakan..."></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="spj_id" value="<?=$spj_id?>">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<button onclick="return confirm('Apakah anda yakin akan mengembalikan pengajuan ini?');" class="btn btn-sm btn-danger mb-2 fw800" type="submit" value="tolak" name="tolak" style="width: 100%;">Kembalikan</button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div>
<div class="modal fade" id="modal-tolak-bendahara">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16">Alasan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control form-control-sm" name="catatan" rows="3" placeholder="Kosongkan jika tidak ada alasan penolakan..."></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="spj_id" value="<?=$spj_id?>">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<button onclick="return confirm('Apakah anda yakin akan mengembalikan pengajuan ini?');" class="btn btn-sm btn-danger mb-2 fw800" type="submit" value="tolak" name="tolak_bendahara" style="width: 100%;">Kembalikan</button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div>
<div id="activator"></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gmaps.js/0.4.25/gmaps.min.js"></script>
<script type="text/javascript">
	function openAbsensi(tanggal)
	{
		$.ajax({
			url: '<?php echo site_url();?>espj/transaksi/daftar_absensi/<?=base64_encode($internal_id)?>/'+btoa(tanggal),
			dataType: 'html',
			beforeSend: function() {
				$('#loading-tanggal').show();
			},
			success: function (data) {
				setTimeout(function(){
					$('#loading-tanggal').hide();
					$('#content-absensi').html(data);
					$('#value_tanggal').val(tanggal);
				}, 500);
			}
		});
	}	

	function loadPlaceholderKomponen(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-0 m-0 p-0" style="padding: 10px;">';
		loading += '<div class="ph-col-12 px-0 mb-0 mt-2">';
		loading += '<div class="ph-picture mb-0"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 px-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 px-0 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 px-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 px-0 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 px-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 px-0 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 px-0 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 px-0 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	function loadOption(id, kategori) {
		var tahun 			 = '<?=$header->tahun_anggaran?>';
		var kode_sts_history = $('#kode_sts_history_'+id).val();
		var kode_kegiatan    = $('#kode_kegiatan_'+id).val();
		var kode_output      = $('#kode_output_'+id).val().split('.')[1];
		var kode_suboutput   = $('#kode_suboutput_'+id).val().split('.')[2];
		var kode_komponen    = $('#kode_komponen_'+id).val().split('.')[3];
		var kode_subkomponen = $('#kode_subkomponen_'+id).val().split('.')[4];
		var kode_akun        = $('#kode_akun_'+id).val().split('.')[5];
		var kode_item        = $('#kode_item_'+id).val().split('.')[6];
		var selected 		 = '';

		if (kategori == 'kegiatan') {
			var kode_kegiatan    = $('#kode_kegiatan_'+id).val();
		} else if (kategori == 'output') {
			var kode_kegiatan    = $('#kode_output_'+id).val().split('.')[0];
			var kode_output      = $('#kode_output_'+id).val().split('.')[1];
		} else if (kategori == 'suboutput') {
			var kode_kegiatan    = $('#kode_suboutput_'+id).val().split('.')[0];
			var kode_output      = $('#kode_suboutput_'+id).val().split('.')[1];
			var kode_suboutput   = $('#kode_suboutput_'+id).val().split('.')[2];
		} else if (kategori == 'komponen') {
			var kode_kegiatan    = $('#kode_komponen_'+id).val().split('.')[0];
			var kode_output      = $('#kode_komponen_'+id).val().split('.')[1];
			var kode_suboutput   = $('#kode_komponen_'+id).val().split('.')[2];
			var kode_komponen    = $('#kode_komponen_'+id).val().split('.')[3];
		} else if (kategori == 'subkomponen') {
			var kode_kegiatan    = $('#kode_subkomponen_'+id).val().split('.')[0];
			var kode_output      = $('#kode_subkomponen_'+id).val().split('.')[1];
			var kode_suboutput   = $('#kode_subkomponen_'+id).val().split('.')[2];
			var kode_komponen    = $('#kode_subkomponen_'+id).val().split('.')[3];
			var kode_subkomponen = $('#kode_subkomponen_'+id).val().split('.')[4];
		} else if (kategori == 'akun') {
			var kode_kegiatan    = $('#kode_akun_'+id).val().split('.')[0];
			var kode_output      = $('#kode_akun_'+id).val().split('.')[1];
			var kode_suboutput   = $('#kode_akun_'+id).val().split('.')[2];
			var kode_komponen    = $('#kode_akun_'+id).val().split('.')[3];
			var kode_subkomponen = $('#kode_akun_'+id).val().split('.')[4];
			var kode_akun 		 = $('#kode_akun_'+id).val().split('.')[5];
		} else if (kategori == 'item') {
			var kode_kegiatan    = $('#kode_item_'+id).val().split('.')[0];
			var kode_output      = $('#kode_item_'+id).val().split('.')[1];
			var kode_suboutput   = $('#kode_item_'+id).val().split('.')[2];
			var kode_komponen    = $('#kode_item_'+id).val().split('.')[3];
			var kode_subkomponen = $('#kode_item_'+id).val().split('.')[4];
			var kode_akun 		 = $('#kode_item_'+id).val().split('.')[5];
			var kode_item 		 = $('#kode_item_'+id).val().split('.')[5];
		}

		if (kode_kegiatan == null) { kode_kegiatan = 'ALL'; }
		if (kode_output == null) { kode_output = 'ALL'; }
		if (kode_suboutput == null) { kode_suboutput = 'ALL'; }
		if (kode_komponen == null) { kode_komponen = 'ALL'; }
		if (kode_subkomponen == null) { kode_subkomponen = 'ALL'; }
		if (kode_akun == null) { kode_akun = 'ALL'; }
		if (kode_item == null) { kode_item = 'ALL'; }

		if (kategori == 'kegiatan') {
			var html = '<option value="">Pilih KRO</option>';
		} else if (kategori == 'output') {
			var html = '<option value="">Pilih RO</option>';
		} else if (kategori == 'suboutput') {
			var html = '<option value="">Pilih Komponen</option>';
		} else if (kategori == 'komponen') {
			var html = '<option value="">Pilih Sub Komponen</option>';
		} else if (kategori == 'subkomponen') {
			var html = '<option value="">Pilih Akun</option>';
		} else if (kategori == 'akun') {
			var html = '<option value="">Pilih Detail</option>';
		}

		if (kategori == 'subkomponen' || kategori == 'akun' || kategori == 'item') {
			$.ajax({
				type: "POST",
				url: "<?=site_url()?>espj/transaksi/get_uraian_anggaran",
				dataType: "json",
				data: {
					tahun: tahun,
					kode_sts_history: kode_sts_history,
					kode_kegiatan: kode_kegiatan,
					kode_output: kode_output,
					kode_suboutput: kode_suboutput,
					kode_komponen: kode_komponen,
					kode_subkomponen: kode_subkomponen,
					kode_akun: kode_akun,
					kode_item: kode_item,
					kategori: kategori,
				},
				success: function(json){		
					$.each(json, function(i, value) {
						if (kategori == 'kegiatan') {
							if (kode_kegiatan+'.'+kode_output == value.kode_kegiatan+'.'+value.kode_output) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'">'+value.kode_kegiatan+'.'+value.kode_output+' - '+value.uraian_output+'</option>';
							$('#kode_output_'+id).html(html);
						} else if (kategori == 'output') {
							if (kode_kegiatan+'.'+kode_output+'.'+kode_suboutput == value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'">'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+' - '+value.uraian_suboutput+'</option>';
							$('#kode_suboutput_'+id).html(html);
						} else if (kategori == 'suboutput') {
							if (kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen == value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'">'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+' - '+value.uraian_komponen+'</option>';
							$('#kode_komponen_'+id).html(html);
						} else if (kategori == 'komponen') {
							if (kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen == value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+'">'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+' - '+value.uraian_subkomponen+'</option>';
							$('#kode_subkomponen_'+id).html(html);
						} else if (kategori == 'subkomponen') {
							if (kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen+'.'+kode_akun == value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+'.'+value.kode_akun) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+'.'+value.kode_akun+'">'+value.kode_akun+' - '+value.uraian_akun+'</option>';
							$('#kode_akun_'+id).html(html);
						} else if (kategori == 'akun') {
							if (kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen+'.'+kode_akun+'.'+kode_item == value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+'.'+value.kode_akun+'.'+value.kode_item) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+'.'+value.kode_akun+'.'+value.kode_item+'">'+value.kode_item+' - '+value.uraian_item+'</option>';
							$('#kode_item_'+id).html(html);
						}
					});
				},
			});
		}

		if (kategori == 'kegiatan') {
		} else if (kategori == 'output') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
		} else if (kategori == 'suboutput') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
			$('#kode_output_'+id).val(kode_kegiatan+'.'+kode_output).trigger('change');
		} else if (kategori == 'komponen') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
			$('#kode_output_'+id).val(kode_kegiatan+'.'+kode_output).trigger('change');
			$('#kode_suboutput_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput).trigger('change');
		} else if (kategori == 'subkomponen') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
			$('#kode_output_'+id).val(kode_kegiatan+'.'+kode_output).trigger('change');
			$('#kode_suboutput_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput).trigger('change');
			$('#kode_komponen_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen).trigger('change');
		} else if (kategori == 'akun') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
			$('#kode_output_'+id).val(kode_kegiatan+'.'+kode_output).trigger('change');
			$('#kode_suboutput_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput).trigger('change');
			$('#kode_komponen_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen).trigger('change');
			$('#kode_subkomponen_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen).trigger('change');
		} else if (kategori == 'item') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
			$('#kode_output_'+id).val(kode_kegiatan+'.'+kode_output).trigger('change');
			$('#kode_suboutput_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput).trigger('change');
			$('#kode_komponen_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen).trigger('change');
			$('#kode_subkomponen_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen).trigger('change');
			$('#kode_akun_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen+'.'+kode_akun).trigger('change');
		}
	}

	function loadFormShareWhatsApp(internal_id, spj_id) {
		$.ajax({
			type: "POST",
			url: '<?php echo site_url();?>espj/transaksi/pengajuan_perjadin_share_wa',
			dataType: 'html',
			data: {
				internal_id: internal_id,
				spj_id: spj_id,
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
			success: function (data) {
				setTimeout(function(){
					$.unblockUI();
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	function setTimerShareWhatsApp() {
		$('#timer-whatsapp').show();
		$('.share-whatsapp').attr('disabled','disabled');
        var display = document.querySelector('#timer-whatsapp');
		var timer   = 60, seconds;
		var intervalId;
		intervalId  = setInterval(function () {
			seconds = parseInt(timer % 60, 10);
			seconds = seconds < 10 ? "[0" + seconds +"]" : "["+seconds+"]";
			display.textContent = seconds;
			if (--timer < 0) {
				clearInterval(intervalId);
				$('.share-whatsapp').prop('disabled', false);
				$('#timer-whatsapp').hide();
			}
		}, 1000);
	}

	function loadSPBy(kategori, kode) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_spby/'+btoa(kategori)+'/'+btoa(kode),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('spby-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#spby-content').html(result);
				}, 200);
			},
		});
	}

	function loadSP2D(kategori, kode) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_sp2d/'+btoa(kategori)+'/'+btoa(kode),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('sp2d-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#sp2d-content').html(result);
				}, 200);
			},
		});
	}

	function loadSPP(kategori, kode) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_spp/'+btoa(kategori)+'/'+btoa(kode),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('spp-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#spp-content').html(result);
				}, 200);
			},
		});
	}

	function loadSPM(kategori, kode) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_spm/'+btoa(kategori)+'/'+btoa(kode),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('spm-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#spm-content').html(result);
				}, 200);
			},
		});
	}

	function loadHonorNarsum(internal_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_honor_narsum/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('honor-narasum-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#honor-narasum-content').html(result);
				}, 200);
			},
		});
	}

	function loadPaketMeeting(internal_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_paket_meeting/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('paket-meeting-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#paket-meeting-content').html(result);
				}, 200);
			},
		});
	}

	function loadNonPerjadin(internal_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_nonperjadin/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('nonperjadin-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#nonperjadin-content').html(result);
				}, 200);
			},
		});
	}

	function varifikasiAI(pegawai_id) {
		$.ajax({
			type: "POST",
			url: '<?php echo site_url();?>espj/transaksi/ai_varifikasi',
			dataType: 'json',
			data: {
				internal_id: '<?=$internal_id?>',
				spj_id: '<?=$spj_id?>',
				pegawai_id: pegawai_id
			},
			beforeSend: function() {
				$('#verifikasiAIResult-' + pegawai_id).html(`
					<div class="text-center">
					<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i>
					<br>Memproses verifikasi AI...
					</div>
				`);
				$('#verifikasiAIButton-' + pegawai_id).attr('disabled', 'disabled');
			},
			success: function (dt) {
				$('#verifikasiAIResult-' + pegawai_id).html('');

				if (dt.status === 'error') {
					$('#verifikasiAIResult-' + pegawai_id).html(`
						<div class="text-danger">
						<b>${dt.msg}</b><br>
						Pastikan workflow AI di n8n sedang aktif.
						</div>
					`);
					$('#verifikasiAIButton-' + pegawai_id).removeAttr('disabled');
					return;
				}

				if (Array.isArray(dt.hasil) && dt.hasil.length > 0) {
					let combinedText = '';

					dt.hasil.forEach((item, i) => {
					const nominal_input = item.nominal_input || 0;
					const total_ocr = item.total_ocr || 0;
					const selisih = item.selisih || 0;

					combinedText += `
						<div class="ai-block">
						<div class="ai-title"><b>${i + 1}. ${item.nama_komponen || '-'}</b></div>
						<div><b>Status:</b> ${item.status || '-'}</div>
						<div><b>Nominal Input:</b> Rp${nominal_input.toLocaleString('id-ID')}</div>
						<div><b>Total OCR:</b> Rp${total_ocr.toLocaleString('id-ID')}</div>
						<div><b>Selisih:</b> Rp${selisih.toLocaleString('id-ID')}</div>
						<div><b>Catatan:</b> ${item.catatan || '-'}</div>
						</div>
					`;
					});

					typeEffectHTML(`#verifikasiAIResult-${pegawai_id}`, combinedText, 20);
				} else {
					$('#verifikasiAIResult-' + pegawai_id).html(`
					<div class="text-danger">
						<b>Tidak ada hasil analisis dari AI.</b><br>
						Pastikan server n8n dalam kondisi aktif.
					</div>
					`);
				}

				$('#verifikasiAIButton-' + pegawai_id).removeAttr('disabled');
			},
			error: function () {
				$('#verifikasiAIResult-' + pegawai_id).html(`
					<div class="text-danger">
					<b>Terjadi kesalahan koneksi.</b><br>
					Server AI tidak merespons atau tidak dapat dijangkau.
					</div>
				`);
				$('#verifikasiAIButton-' + pegawai_id).removeAttr('disabled');
			}
		});
	}

	// Fungsi efek ngetik tapi tetap render HTML (nggak escape tag)
	function typeEffectHTML(selector, htmlContent, speed = 25) {
		const target = $(selector);
		target.html(''); // Bersihkan isi
		const tempDiv = $('<div>').html(htmlContent);
		const text = tempDiv.text(); // ambil text murni
		const htmlTags = tempDiv.html(); // simpan versi HTML
		let index = 0;
		let buffer = '';

		const interval = setInterval(() => {
			// ambil karakter per karakter dari versi HTML agar tag tetap kebaca
			buffer = htmlTags.substring(0, index);
			target.html(buffer);
			index++;
			if (index > htmlTags.length) {
			clearInterval(interval);
			target.html(htmlContent); // setelah selesai, pastikan full HTML ter-render
			}
		}, speed);
	}
	
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.nilai-realisasi').setMask();

		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging": false,
			"aaSorting": [],
			"ordering": false,
			"info":     false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

		$("#datatable2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"pageLength": 100,
			"aaSorting": [],
			"ordering": false,
			"info":     false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

		$("#datatable3").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"pageLength": 100,
			"aaSorting": [],
			"ordering": false,
			"info":     false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

		$("#datatable4").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": false,
			"pageLength": 100,
			"aaSorting": [],
			"ordering": false,
			"info":     false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

		// HONORARIUM NARASUMBER
		loadHonorNarsum('<?=$internal_id?>'); 

		// PAKET MEETING
		loadPaketMeeting('<?=$internal_id?>'); 

		// NON PERJADIN
		loadNonPerjadin('<?=$internal_id?>'); 

		// SPBY
		loadSPBy('PERJADIN', '<?=$spj_id?>');

		// SP2D
		loadSP2D('PERJADIN', '<?=$spj_id?>');

		// SPP
		loadSPP('PERJADIN', '<?=$spj_id?>');

		// SPM
		loadSPM('PERJADIN', '<?=$spj_id?>');

		// SHARE REMINDER WHATSAPP
		$('.share-whatsapp').on('click', function() {
			var internal_id = '<?=$internal_id?>';
			var spj_id 		= '<?=$spj_id?>';
			loadFormShareWhatsApp(internal_id, spj_id);
		});

		// MANAGE MATA ANGGARAN
		$('body').on('click', '.add-anggaran', function() {
			var bcount_anggaran = Math.floor(Math.random() * 500) + 1;
			$('#space-mak').append("<div class='card p-2 mt-2 mb-0 shadow-none border'><input type='hidden' name='kode_sts_history[]' id='kode_sts_history_"+bcount_anggaran+"' value='<?=$status_history->kode_sts_history?>'><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_kegiatan[]', $list_kegiatan, '', '', "class='kode_kegiatan form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_output[]', $list_output, '', '', "class='kode_output form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_suboutput[]', $list_suboutput, '', '', "class='kode_suboutput form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_komponen[]', $list_komponen, '', '', "class='kode_komponen form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_subkomponen[]', $list_subkomponen, '', '', "class='kode_subkomponen form-control form-control-sm select3' required")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_akun[]', $list_akuns, '', '', "class='kode_akun form-control form-control-sm select3' required")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_item[]', $list_item, '', '', "class='kode_item form-control form-control-sm select3' required")) ?></div><div class='form-group row mb-0'><label class='col-sm-4 mt-1 fs14'>Nilai Realisasi</label><div class='col-sm-6'><input type='text' alt='integer' name='nilai[]' class='form-control form-control-sm text-right nilai-realisasi' value='0' placeholder='Nilai Realisasi' required/></div><div class='col-sm-2'><button type='button' class='btn btn-sm btn-block btn-danger remove-anggaran' title='Hapus Pemetaan Anggaran'><i class='fa fa-trash'></i></button></div></div>");
			
			$('#space-mak .card:last').find('.kode_kegiatan').attr('id', 'kode_kegiatan_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_output').attr('id', 'kode_output_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_suboutput').attr('id', 'kode_suboutput_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_komponen').attr('id', 'kode_komponen_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_subkomponen').attr('id', 'kode_subkomponen_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_akun').attr('id', 'kode_akun_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_item').attr('id', 'kode_item_' + bcount_anggaran);
			$('.select3').select2();
			$('.nilai-realisasi').setMask();
		});

		$("#space-mak").delegate(".remove-anggaran", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest(".card");
			if ($('#space-mak .card').length > 1) {
				var setuju = confirm('Anda Yakin Menghapus Data?');
				if (setuju == true) {
					trdel.closest(".card").remove();
				}
			}
		});

		$("#form-mak").on("submit", function(e) {
			var form     = $('#form-mak')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>espj/transaksi/save_peta_anggaran';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-mak-loading').show(); 
					$('.form-mak-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							location.reload();
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-mak-loading').hide(); 
							$('.form-mak-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

		$('body').on('change', '.kode_kegiatan', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'kegiatan');
		});
		$('body').on('change', '.kode_output', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'output');
		});
		$('body').on('change', '.kode_suboutput', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'suboutput');
		});
		$('body').on('change', '.kode_komponen', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'komponen');
		});
		$('body').on('change', '.kode_subkomponen', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'subkomponen');
		});
		$('body').on('change', '.kode_akun', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'akun');
		});
		$('body').on('change', '.kode_item', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'item');
		});
		// END MANAGE MATA ANGGARAN

		// OPEN RINCI KOMPONEN DETAIL
		$('body').on('click', '.open-detail', function() {
			var exId 			 = $(this).attr('aria-controls').split('-');
			var internal_id 	 = exId[1];
			var spj_id 			 = exId[2];
			var spj_pelaksana_id = exId[3];
			var spj_content_id   = 'tr-'+internal_id+'-'+spj_id+'-'+spj_pelaksana_id;
			$.ajax({
				url: '<?php echo site_url(); ?>espj/transaksi/pengajuan_perjadin_detail/'+btoa(internal_id)+'/'+btoa(spj_id)+'/'+btoa(spj_pelaksana_id),
				dataType: 'html',
				beforeSend: function() {
					loadPlaceholderKomponen(spj_content_id);
				},
				success: function(result) {
					setTimeout(function() {
						$('#'+spj_content_id).html(result);
					}, 100);
				},
			});
		});

		// OPEN RINCI BMN
		$('body').on('click', '.open-detail-bmn', function() {
			var exId = $(this).attr("id").split(":");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/transaksi/peminjaman_content_detail/'+btoa(exId[0])+'/'+btoa(exId[1]),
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

		// KOMENTAR
		$('body').on('click', '#kirim-komentar', function() {
			var spj_id      = '<?=$spj_id?>';
			var internal_id = '<?=$internal_id?>';
			var message     = $('#message').val();
			if (message.trim() == '')
			{
				$('#message').focus();
			}
			else
			{
				$.ajax({
					url: '<?php echo site_url(); ?>espj/transaksi/save_komentar',
					type: "POST",
					dataType: 'json',
					data: {"spj_id" : spj_id, "internal_id" : internal_id, "message" : message},
					success: function(data) {
						if (data.status == 'success')
						{
							loadKomentar();
							loadKomentarJumlah();
							$('#message').val('');
							$('#message').focus();
						}
						Toast.fire({
							icon: data.status,
							title: data.msg
						});
					}
				});
			}
		});

		// OPEN RINCIAN TANGGAL
		$('body').on('click', '.open-tanggal', function() {
			var spj_pelaksana_id = $(this).attr("id");
			$('#space-'+spj_pelaksana_id).show();
		});

		// SHOW DOUBLE PENUGASAN
		$('body').on('click', '.show-double', function() {
			var auditor_id  = $(this).attr("id");
			var internal_id = '<?=$internal_id?>';
			var start_date  = '<?=$detail->start_date?>';
			var end_date    = '<?=$detail->end_date?>';
			$.ajax({
				url: '<?php echo site_url(); ?>audit/manajemen/get_double_penugasan_sidebar/'+btoa(internal_id)+'/'+btoa(auditor_id)+'/'+btoa(start_date)+'/'+btoa(end_date),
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
					$.unblockUI();
					$('.sidebar_penugasan').html(data);
					$(".sidebar_penugasan").toggleClass('is-shift-sidebar-penugasan');
				}
			});
		});

		// OPEN ST
		$('body').on('click', '.open-st', function() {
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($internal_id)?>',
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

		// UPLOAD LAMPIRAN SPBy
		$('body').on('click', '.upload-spby', function() {
			var kategori_spj      = 1;
			var kategori_lampiran = 'BUKTI SPBY';
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_lampiran_spby/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(kategori_spj)+'/'+btoa(kategori_lampiran),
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

		// UPLOAD BUKTI BAYAR, KUITANSI, PAJAK
		$('body').on('click', '.bukti-keuangan', function() {
			var kategori_spj      = 1;
			var kategori_lampiran = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_lampiran_keuangan/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(kategori_spj)+'/'+btoa(kategori_lampiran),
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

		// TANDA TANGAN SPJ
		$('body').on('click', '.signature-pelaksana', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_signature_pelaksana/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id),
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

		$('body').on('click', '.copy-link-spj', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			var url_value = '<?php echo site_url();?>api/espj/spj_pelaksana_ttd/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id);
			navigator.clipboard.writeText(url_value);
			prompt('Press Ctrl + C, then Enter to copy to clipboard', url_value);
			Toast.fire({
				icon: 'success',
				title: 'Link url SPJ berhasil di copy'
			});
		});

		$('body').on('click', '.simpan-spby', function() {
			var confirmSPBy = confirm("Apakah anda yakin nomor SPBy sudah benar?");
			if (confirmSPBy)
			{
				var realisasi_satker_id = $("#realisasi_satker_id").val();
				var nomor_spby 				  = $("#nomor_spby").val();
				$.ajax({
					url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_spby/<?=base64_encode($spj_id)?>/'+btoa(realisasi_satker_id)+'/'+btoa(nomor_spby),
					dataType: 'json',
					success: function(data) {
						Toast.fire({
							icon: data.status,
							title: data.msg
						});
					}
				});
			}
		});

		$('body').on('click', '.manage-spby', function() {
			var internal_id = '<?=$internal_id?>';
			var kategori    = 'PERJADIN';
			var kode	 	= '<?=$spj_id?>';
			var nominal     = '<?=($ttransportasi + $tharian + $tpenginapan + $trepresentasi) * 1?>';
			var satker_id   = '<?=$detail->pelaksana_id?>';
			$.ajax({
				type: "POST",
				url: '<?php echo site_url();?>espj/transaksi/manage_spby',
				dataType: 'html',
				data: {
					internal_id: internal_id,
					kategori: kategori,
					kode: kode,
					nominal: nominal,
					satker_id: satker_id,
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
				success: function (data) {
					setTimeout(function(){
						$.unblockUI();
						$('#activator').html(data);
					}, 200);
				}
			});
		});

		$('body').on('click', '.manage-sp2d', function() {
			var internal_id = '<?=$internal_id?>';
			var kategori    = 'PERJADIN';
			var kode	 	= '<?=$spj_id?>';
			var nominal     = '<?=($ttransportasi + $tharian + $tpenginapan + $trepresentasi) * 1?>';
			var satker_id   = '<?=$detail->pelaksana_id?>';
			$.ajax({
				type: "POST",
				url: '<?php echo site_url();?>espj/transaksi/manage_sp2d',
				dataType: 'html',
				data: {
					internal_id: internal_id,
					kategori: kategori,
					kode: kode,
					nominal: nominal,
					satker_id: satker_id,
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
				success: function (data) {
					setTimeout(function(){
						$.unblockUI();
						$('#activator').html(data);
					}, 200);
				}
			});
		});

		$('body').on('click', '.manage-spm', function() {
			var internal_id = '<?=$internal_id?>';
			var kategori    = 'PERJADIN';
			var kode	 	= '<?=$spj_id?>';
			var nominal     = '<?=($ttransportasi + $tharian + $tpenginapan + $trepresentasi) * 1?>';
			var satker_id   = '<?=$detail->pelaksana_id?>';
			$.ajax({
				type: "POST",
				url: '<?php echo site_url();?>espj/transaksi/manage_spm',
				dataType: 'html',
				data: {
					internal_id: internal_id,
					kategori: kategori,
					kode: kode,
					nominal: nominal,
					satker_id: satker_id,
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
				success: function (data) {
					setTimeout(function(){
						$.unblockUI();
						$('#activator').html(data);
					}, 200);
				}
			});
		});

		$('body').on('click', '.manage-spp', function() {
			var internal_id = '<?=$internal_id?>';
			var kategori    = 'PERJADIN';
			var kode	 	= '<?=$spj_id?>';
			var nominal     = '<?=($ttransportasi + $tharian + $tpenginapan + $trepresentasi) * 1?>';
			var satker_id   = '<?=$detail->pelaksana_id?>';
			$.ajax({
				type: "POST",
				url: '<?php echo site_url();?>espj/transaksi/manage_spp',
				dataType: 'html',
				data: {
					internal_id: internal_id,
					kategori: kategori,
					kode: kode,
					nominal: nominal,
					satker_id: satker_id,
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
				success: function (data) {
					setTimeout(function(){
						$.unblockUI();
						$('#activator').html(data);
					}, 200);
				}
			});
		});

		<?php
		if ($header->status == 2 || $header->status == 7)
		{
			?>
			$('body').on('change', '.cb-sesuai-all', function() {
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa('ALL')+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-sesuai").attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa('ALL')+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-sesuai").attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}
					});
				}
			});

			$('body').on('change', '.cb-sesuai', function() {
				var spj_pelaksana_id = $(this).attr("id").split("-")[2];
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#cb-sesuai-"+spj_pelaksana_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.verifikasi == 1)
							{
								$(".cb-sesuai-all").attr('checked', true);
							}
							else
							{
								$(".cb-sesuai-all").attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#cb-sesuai-"+spj_pelaksana_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.verifikasi == 1)
							{
								$(".cb-sesuai-all").attr('checked', true);
							}
							else
							{
								$(".cb-sesuai-all").attr('checked', false);
							}
						}
					});
				}
			});

			$('body').on('change', '.cb-sesuai2-all', function() {
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi2_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa('ALL')+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-sesuai2").attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi2_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa('ALL')+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-sesuai2").attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}
					});
				}
			});

			$('body').on('change', '.cb-sesuai2', function() {
				var spj_pelaksana_id = $(this).attr("id").split("-")[2];
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi2_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#cb-sesuai2-"+spj_pelaksana_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.verifikasi == 1)
							{
								$(".cb-sesuai2-all").attr('checked', true);
							}
							else
							{
								$(".cb-sesuai2-all").attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi2_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#cb-sesuai2-"+spj_pelaksana_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.verifikasi == 1)
							{
								$(".cb-sesuai2-all").attr('checked', true);
							}
							else
							{
								$(".cb-sesuai2-all").attr('checked', false);
							}
						}
					});
				}
			});

			$('.add-note-ppk').bind('click', function(e) {
				e.preventDefault();
				var spj_pelaksana_id = $(this).attr("id");
				$.ajax({
					url: '<?php echo site_url();?>espj/transaksi/pengajuan_verifikasi_catatan_ppk/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id),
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
			<?php
		}
		?>

		<?php
		if ($header->status == 5)
		{
			?>
			$('body').on('change', '.cb-bayar-all', function() {
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa('ALL')+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-bayar").attr('checked', true);

								$(".cb-transportasi").attr('checked', true);
								$(".cb-harian").attr('checked', true);
								$(".cb-penginapan").attr('checked', true);
								$(".cb-representasi").attr('checked', true);

								$(".cb-rinci-transportasi").attr('checked', true);
								$(".cb-rinci-harian").attr('checked', true);
								$(".cb-rinci-penginapan").attr('checked', true);
								$(".cb-rinci-representasi").attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa('ALL')+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-bayar").attr('checked', false);

								$(".cb-transportasi").attr('checked', false);
								$(".cb-harian").attr('checked', false);
								$(".cb-penginapan").attr('checked', false);
								$(".cb-representasi").attr('checked', false);

								$(".cb-rinci-transportasi").attr('checked', false);
								$(".cb-rinci-harian").attr('checked', false);
								$(".cb-rinci-penginapan").attr('checked', false);
								$(".cb-rinci-representasi").attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}
					});
				}
			});

			$('body').on('change', '.cb-bayar', function() {
				var spj_pelaksana_id = $(this).attr("id").split("-")[2];
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);

								$(".cb-transportasi-all-"+spj_pelaksana_id).attr('checked', true);
								$(".cb-harian-all-"+spj_pelaksana_id).attr('checked', true);
								$(".cb-penginapan-all-"+spj_pelaksana_id).attr('checked', true);
								$(".cb-representasi-all-"+spj_pelaksana_id).attr('checked', true);

								$(".cb-rinci-transportasi-"+spj_pelaksana_id).attr('checked', true);
								$(".cb-rinci-harian-"+spj_pelaksana_id).attr('checked', true);
								$(".cb-rinci-penginapan-"+spj_pelaksana_id).attr('checked', true);
								$(".cb-rinci-representasi-"+spj_pelaksana_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.bayar == 1)
							{
								$(".cb-bayar-all").attr('checked', true);
							}
							else
							{
								$(".cb-bayar-all").attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);

								$(".cb-transportasi-all-"+spj_pelaksana_id).attr('checked', false);
								$(".cb-harian-all-"+spj_pelaksana_id).attr('checked', false);
								$(".cb-penginapan-all-"+spj_pelaksana_id).attr('checked', false);
								$(".cb-representasi-all-"+spj_pelaksana_id).attr('checked', false);

								$(".cb-rinci-transportasi-"+spj_pelaksana_id).attr('checked', false);
								$(".cb-rinci-harian-"+spj_pelaksana_id).attr('checked', false);
								$(".cb-rinci-penginapan-"+spj_pelaksana_id).attr('checked', false);
								$(".cb-rinci-representasi-"+spj_pelaksana_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.bayar == 1)
							{
								$(".cb-bayar-all").attr('checked', true);
							}
							else
							{
								$(".cb-bayar-all").attr('checked', false);
							}
						}
					});
				}
			});

			$('.add-note-bendahara').bind('click', function(e) {
				e.preventDefault();
				var spj_pelaksana_id = $(this).attr("id");
				$.ajax({
					url: '<?php echo site_url();?>espj/transaksi/pengajuan_pembayaran_catatan_bendahara/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id),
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

			// Rinci Transportasi
			$('body').on('change', '.cb-transportasi', function() {
				var spj_pelaksana_id = $(this).attr("id");
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(1)?>/'+btoa(spj_pelaksana_id)+'/<?=base64_encode('ALL')?>/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-rinci-transportasi-"+spj_pelaksana_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(1)?>/'+btoa(spj_pelaksana_id)+'/<?=base64_encode('ALL')?>/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-rinci-transportasi-"+spj_pelaksana_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				}
			});

			$('body').on('change', '.cb-rinci-transportasi', function() {
				var spj_pelaksana_id        = $(this).attr("id").split("-")[0];
				var spj_pelaksana_detail_id = $(this).attr("id").split("-")[1];
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(1)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(spj_pelaksana_detail_id)+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#"+spj_pelaksana_id+"-"+spj_pelaksana_detail_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar == 1)
							{
								$(".cb-transportasi-all-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$(".cb-transportasi-all-"+spj_pelaksana_id).attr('checked', false);
							}

							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(1)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(spj_pelaksana_detail_id)+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#"+spj_pelaksana_id+"-"+spj_pelaksana_detail_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar == 1)
							{
								$(".cb-transportasi-all-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$(".cb-transportasi-all-"+spj_pelaksana_id).attr('checked', false);
							}

							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				}
			});

			// Rinci Harian
			$('body').on('change', '.cb-harian', function() {
				var spj_pelaksana_id = $(this).attr("id");
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(2)?>/'+btoa(spj_pelaksana_id)+'/<?=base64_encode('ALL')?>/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-rinci-harian-"+spj_pelaksana_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(2)?>/'+btoa(spj_pelaksana_id)+'/<?=base64_encode('ALL')?>/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-rinci-harian-"+spj_pelaksana_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				}
			});

			$('body').on('change', '.cb-rinci-harian', function() {
				var spj_pelaksana_id        = $(this).attr("id").split("-")[0];
				var spj_pelaksana_detail_id = $(this).attr("id").split("-")[1];
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(2)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(spj_pelaksana_detail_id)+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#"+spj_pelaksana_id+"-"+spj_pelaksana_detail_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar == 1)
							{
								$(".cb-harian-all-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$(".cb-harian-all-"+spj_pelaksana_id).attr('checked', false);
							}

							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(2)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(spj_pelaksana_detail_id)+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#"+spj_pelaksana_id+"-"+spj_pelaksana_detail_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar == 1)
							{
								$(".cb-harian-all-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$(".cb-harian-all-"+spj_pelaksana_id).attr('checked', false);
							}

							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				}
			});

			// Rinci Penginapan
			$('body').on('change', '.cb-penginapan', function() {
				var spj_pelaksana_id = $(this).attr("id");
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(3)?>/'+btoa(spj_pelaksana_id)+'/<?=base64_encode('ALL')?>/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-rinci-penginapan-"+spj_pelaksana_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(3)?>/'+btoa(spj_pelaksana_id)+'/<?=base64_encode('ALL')?>/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-rinci-penginapan-"+spj_pelaksana_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				}
			});

			$('body').on('change', '.cb-rinci-penginapan', function() {
				var spj_pelaksana_id        = $(this).attr("id").split("-")[0];
				var spj_pelaksana_detail_id = $(this).attr("id").split("-")[1];
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(3)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(spj_pelaksana_detail_id)+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#"+spj_pelaksana_id+"-"+spj_pelaksana_detail_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar == 1)
							{
								$(".cb-penginapan-all-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$(".cb-penginapan-all-"+spj_pelaksana_id).attr('checked', false);
							}

							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(3)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(spj_pelaksana_detail_id)+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#"+spj_pelaksana_id+"-"+spj_pelaksana_detail_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar == 1)
							{
								$(".cb-penginapan-all-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$(".cb-penginapan-all-"+spj_pelaksana_id).attr('checked', false);
							}

							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				}
			});

			// Rinci Representasi
			$('body').on('change', '.cb-representasi', function() {
				var spj_pelaksana_id = $(this).attr("id");
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(4)?>/'+btoa(spj_pelaksana_id)+'/<?=base64_encode('ALL')?>/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-rinci-representasi-"+spj_pelaksana_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(4)?>/'+btoa(spj_pelaksana_id)+'/<?=base64_encode('ALL')?>/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-rinci-representasi-"+spj_pelaksana_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				}
			});

			$('body').on('change', '.cb-rinci-representasi', function() {
				var spj_pelaksana_id        = $(this).attr("id").split("-")[0];
				var spj_pelaksana_detail_id = $(this).attr("id").split("-")[1];
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(4)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(spj_pelaksana_detail_id)+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#"+spj_pelaksana_id+"-"+spj_pelaksana_detail_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar == 1)
							{
								$(".cb-representasi-all-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$(".cb-representasi-all-"+spj_pelaksana_id).attr('checked', false);
							}

							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_rinci_status/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>/<?=base64_encode(4)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(spj_pelaksana_detail_id)+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#"+spj_pelaksana_id+"-"+spj_pelaksana_detail_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
							if (data.bayar == 1)
							{
								$(".cb-representasi-all-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$(".cb-representasi-all-"+spj_pelaksana_id).attr('checked', false);
							}

							if (data.bayar_pelaksana == 1)
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							else
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
						}
					});
				}
			});
			<?php
		}
		?>

		<?php
		if ($detail_lokasi)
		{
			?>
			// GMPStart();
			<?php
		}
		?>

		$('.download-lampiran').bind('click', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			var url = '<?php echo site_url();?>espj/transaksi/download_lampiran_pelaksana_zip/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id);
			window.open(url,'_blank');
		});

		$('.cetak-pengajuan-spj').bind('click', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			var url = '<?php echo site_url();?>espj/transaksi/pengajuan_cetak_single/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id);
			window.open(url,'_blank');
		});

		$('.ubah-pengajuan-spj').bind('click', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_detail/<?=base64_encode($internal_id)?>/<?=base64_encode('SINGLE-UPDATE')?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id);
			window.location.href = url;
		});

		$('.mapping-urutan-komponen').bind('click', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_mapping/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id);
			window.location.href = url;
		});

		$('.manage-bukti-spj').bind('click', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_upload/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id);
			window.location.href = url;
		});

		$('.monitoring-bukti-fisik').bind('click', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_monitoring_bukti/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id)+'/<?=base64_encode("ALL")?>';
			window.location.href = url;
		});

		$('.hapus-pengajuan-spj').bind('click', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(spj_pelaksana_id);
			var confirmDelete = confirm("Apakah anda yakin akan menghapus pengajuan SPJ ini?");
			if (confirmDelete)
			{
				window.location.href = url;
			}
		});

		href="<?=site_url()?>espj/transaksi/pengajuan_detail/<?=base64_encode($internal_id)?>/<?=base64_encode('SINGLE-UPDATE')?>/<?=base64_encode($spj_id)?>/<?=base64_encode($row->id)?>"

		$('.ubah-anggaran').bind('click', function(e) {
			e.preventDefault();
			var internal_auditor_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_ubah_anggaran/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(internal_auditor_id),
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

		$('.action-ubah-judul').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_ubah_judul/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>',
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

		$('.action-download-all').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_cetak_all/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>',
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

		$('.download-lampiran-all').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/download_lampiran_all_pelaksana_zip/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>',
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

		$('.cetak-spj-nominatif').bind('click', function(e) {
			e.preventDefault();
			var url = '<?php echo site_url();?>espj/transaksi/pengajuan_cetak_nominatif/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>';
			window.open(url, "_blank");
		});

		$('.cetak-spj-visum').bind('click', function(e) {
			e.preventDefault();
			var url = '<?php echo site_url();?>espj/transaksi/pengajuan_cetak_visum/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>';
			window.open(url, "_blank");
		});

		$('.export-cms-bri').bind('click', function(e) {
			e.preventDefault();
			var url = '<?php echo site_url();?>espj/transaksi/excel_cms_perjadin/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>';
			window.open(url, "_blank");
		});

		$('.export-cms-bri2').bind('click', function(e) {
			e.preventDefault();
			var url = '<?php echo site_url();?>espj/transaksi/excel_cms_perjadin2/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>';
			window.open(url, "_blank");
		});

		$('.manage-mak').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_verifikasi_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>',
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

		$('.action-ubah-transportasi-all').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_ubah_transportasi_all/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>',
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

		$('.action-ubah-harian-all').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_ubah_harian_all/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>',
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

		$('.action-hapus-all').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_hapus_all/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>',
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

		$('body').on('change', '.cb-download-all', function() {
			if (this.checked) {
				$(".cb-download").attr('checked', true);
				$(".ip-download").val(1);
			} else {
				$(".cb-download").attr('checked', false);
				$(".ip-download").val(0);
			}
		});

		$('body').on('change', '.cb-download', function() {
			var spj_pelaksana_id = $(this).attr("id").split("-")[2];
			if (this.checked) {
				$("#cb-download-"+spj_pelaksana_id).attr('checked', true);
				$("#ip-download-"+spj_pelaksana_id).val(1);
			} else {
				$("#cb-download-"+spj_pelaksana_id).attr('checked', false);
				$("#ip-download-"+spj_pelaksana_id).val(0);
			}
		});

		$('body').on('change', '.cb-hapus-all', function() {
			if (this.checked) {
				$(".cb-hapus").attr('checked', true);
				$(".ip-hapus").val(1);
			} else {
				$(".cb-hapus").attr('checked', false);
				$(".ip-hapus").val(0);
			}
		});

		$('body').on('change', '.cb-hapus', function() {
			var spj_pelaksana_id = $(this).attr("id").split("-")[2];
			if (this.checked) {
				$("#cb-hapus-"+spj_pelaksana_id).attr('checked', true);
				$("#ip-hapus-"+spj_pelaksana_id).val(1);
			} else {
				$("#cb-hapus-"+spj_pelaksana_id).attr('checked', false);
				$("#ip-hapus-"+spj_pelaksana_id).val(0);
			}
		});

		// Perhitungan Transportasi
		$('body').on('change', '.cb-ubah-transportasi-all', function() {
			if (this.checked) {
				$(".cb-ubah-transportasi").attr('checked', true);
				$(".ip-ubah-transportasi").val(1);
			} else {
				$(".cb-ubah-transportasi").attr('checked', false);
				$(".ip-ubah-transportasi").val(0);
			}
		});

		$('body').on('change', '.cb-ubah-transportasi', function() {
			var spj_pelaksana_id = $(this).attr("id").split("-")[3];
			if (this.checked) {
				$("#cb-ubah-transportasi-"+spj_pelaksana_id).attr('checked', true);
				$("#ip-ubah-transportasi-"+spj_pelaksana_id).val(1);
			} else {
				$("#cb-ubah-transportasi-"+spj_pelaksana_id).attr('checked', false);
				$("#ip-ubah-transportasi-"+spj_pelaksana_id).val(0);
			}
		});

		$('body').on('keyup', '.hari-transportasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungTransportasi(id);
		});

		$('body').on('keyup', '.biaya-transportasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungTransportasi(id);
		});

		// Perhitungan Uang Harian
		$('body').on('change', '.cb-ubah-harian-all', function() {
			if (this.checked) {
				$(".cb-ubah-harian").attr('checked', true);
				$(".ip-ubah-harian").val(1);
			} else {
				$(".cb-ubah-harian").attr('checked', false);
				$(".ip-ubah-harian").val(0);
			}
		});

		$('body').on('change', '.cb-ubah-harian', function() {
			var spj_pelaksana_id = $(this).attr("id").split("-")[3];
			if (this.checked) {
				$("#cb-ubah-harian-"+spj_pelaksana_id).attr('checked', true);
				$("#ip-ubah-harian-"+spj_pelaksana_id).val(1);
			} else {
				$("#cb-ubah-harian-"+spj_pelaksana_id).attr('checked', false);
				$("#ip-ubah-harian-"+spj_pelaksana_id).val(0);
			}
		});

		$('body').on('keyup', '.hari-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		$('body').on('keyup', '.biaya-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		$('.action-tambah-single').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>espj/transaksi/pengajuan_detail/<?=base64_encode($internal_id)?>/<?=base64_encode('SINGLE-ADD')?>/<?=base64_encode($spj_id)?>");
		});

		$('body').on('click', '.verifikasi-ai', function() {
			var pegawai_id = $(this).attr("data-id");
			varifikasiAI(pegawai_id);
		});

		// ABSENSI
		<?php
		if ($this->auth->user_id() == 582)
		{
			?>
			$('body').on('click', '.signature-absensi', function() {
				var internal_auditor_id = $(this).attr("id").split(":")[0];
				var tanggal_kegiatan    = $(this).attr("id").split(":")[1];
				$.ajax({
					url: '<?php echo site_url();?>espj/transaksi/pengajuan_signature_absensi/<?=base64_encode($internal_id)?>/'+btoa(internal_auditor_id)+'/'+btoa(tanggal_kegiatan),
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

			$('body').on('click', '#add', function() {
				var internal_auditor_id = 0;
				var tanggal_kegiatan    = $('#value_tanggal').val();
				$.ajax({
					url: '<?php echo site_url();?>espj/transaksi/pengajuan_signature_absensi/<?=base64_encode($internal_id)?>/'+btoa(internal_auditor_id)+'/'+btoa(tanggal_kegiatan),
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

			$('body').on('change', '#tanggal_kegiatan', function() {
				var selectedOptionText = $(this).children(':selected').text();
				$("#title").html("Daftar Hadir Hari "+selectedOptionText);
				openAbsensi(this.value);
			});

			openAbsensi('<?=$detail->start_date?>');
			<?php
		}
		?>
		loadKomentar();
		loadKomentarJumlah();

		function loadKomentar()
		{
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/komentar_list/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>',
				dataType: 'html',
				beforeSend: function() {
					$('#loading-komentar').show();
				},
				success: function (data) {
					setTimeout(function(){
						$('#loading-komentar').hide();
						$('#content-komentar').html(data);
					}, 500);
				}
			});
		}

		function loadKomentarJumlah()
		{
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/komentar_jumlah/<?=base64_encode($spj_id)?>/<?=base64_encode($internal_id)?>',
				dataType: 'json',
				success: function (data) {
					setTimeout(function(){
						$('#jumlah-komentar').html(data.jumlah);
					}, 500);
				}
			});
		}
	});

function GMPStart(){
	let map;
	let infoWindow;
	let mapOptions;
	let bounds;

	infoWindow = new google.maps.InfoWindow;
	mapOptions = {
		mapTypeId: google.maps.MapTypeId.ROADMAP,
	}
	map = new google.maps.Map(document.getElementById('map'), mapOptions);
	bounds = new google.maps.LatLngBounds();
	<?php
	foreach ($detail_lokasi as $row_map)
	{
		$nama = $row_map->lokasi_detail;
		$lat  = $row_map->latitude;
		$long = $row_map->longitude;
		?>
		addMarker(<?=$lat?>, <?=$long?>, '<?=$nama?>');
		<?php
	}
	?>

	var location;
	var marker;

	function addMarker(lat, lng, info){
		location = new google.maps.LatLng(lat, lng);
		bounds.extend(location);
		marker = new google.maps.Marker({
			map: map,
			position: location
		});
		map.fitBounds(bounds);

		<?php
		if (COUNT($detail_lokasi) == 1)
		{
			?>
			zoomChangeBoundsListener = google.maps.event.addListenerOnce(map, 'bounds_changed', function(event) {
				if (this.getZoom()){
					this.setZoom(16);
				}
			});
			setTimeout(function(){google.maps.event.removeListener(zoomChangeBoundsListener)}, 2000);
			<?php
		}
		?>

		bindInfoWindow(marker, map, infoWindow, info);
	}

	function bindInfoWindow(marker, map, infoWindow, html){
		google.maps.event.addListener(marker, 'click', function() {
			infoWindow.setContent(html);
			infoWindow.open(map, marker);
		});
	}
}
</script>
