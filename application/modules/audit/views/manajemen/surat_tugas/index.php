<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<!-- <script src="https://maps.googleapis.com/maps/api/js?v=3&key=xxx&libraries=places"></script> -->
<style type="text/css">
	.main-header {
		background: #eeeeee !important;
		border-bottom: 1px solid #cccccc;
	}

	.main-sidebar {
		background: #eeeeee !important;
	}

	[class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link {
		color: #001f3f !important;
	}

	[class*=sidebar-light] .brand-link {
		border-bottom: none;
	}

	.sidebar-dark-dark .nav-sidebar>.nav-item>.nav-link.active,
	.sidebar-light-dark .nav-sidebar>.nav-item>.nav-link.active {
		background-color: #ffffff !important;
		color: #001f3f !important;
	}

	.info a {
		color: #001f3f !important;
	}

	.brand-link {
		background: #eeeeee !important;
	}

	.brand-text {
		color: #001f3f !important;
	}

	.content-wrapper {
		background: #ffffff;
	}

	.main-footer {
		background: #eee;
		border-top: 1px solid #cccccc;
	}

	.content-header .container-fluid {
		display: none;
	}

	.card-header {
		border-bottom: none;
	}

	.select2-container {
		width: auto !important;
	}

	.select2-selection--single {
		height: 100% !important;
		padding-bottom: 0 !important;
	}

	.select2-selection__rendered {
		word-wrap: break-word !important;
		text-overflow: inherit !important;
		white-space: normal !important;
	}

	.select2-results__option[aria-selected] {
		border-top: 1px solid #ccc;
	}

	.select2-container--default .select2-results>.select2-results__options {
		max-height: 400px;
	}

	.header-bluesky {
		background: #eeeeee;
		padding: 8px !important;
		color: #0766cc !important;
		border-radius: 10px 10px 0px 0px;
		font-family: 'Roboto';
		font-weight: 800;
		margin: 0px;
		text-align: left !important;
	}

	.header-bluesky-add {
		float: right;
		font-size: 14px;
		padding: 4px 10px;
		color: white !important;
		background: #0766cc !important;
		border-radius: 10px;
		margin-top: -2px;
		cursor: pointer;
		font-weight: 800;
	}

	.tvalign {
		vertical-align: middle !important;
	}

	.fcdarkblue {
		color: darkblue;
	}

	.badge-default {
		background: #eeeeee;
		font-weight: 400;
		font-size: 12px;
		padding: 4px 6px;
		border: 1px solid #898989;
	}

	td .judul {
		width: auto;
		min-width: 0;
		max-width: 200px;
		display: inline-block;
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
	}

	.table td,
	.table th {
		border-top: 1px solid #808080;
	}

	.table-list {
		border-top: 1px solid #808080;
		border-bottom: 1px solid #808080;
	}

	.cpointer {
		cursor: pointer;
	}

	.fixedHeader {
		background: white !important;
		position: sticky;
		top: 65px;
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

	.lha dl,
	.lha ol,
	.lha ul {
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

	.card-body.p-0 .table tbody>tr>td:last-of-type,
	.card-body.p-0 .table tbody>tr>th:last-of-type,
	.card-body.p-0 .table thead>tr>td:last-of-type,
	.card-body.p-0 .table thead>tr>th:last-of-type {
		padding-right: 0.3rem;
	}

	.card-body.p-0 .table tbody>tr>td:first-of-type,
	.card-body.p-0 .table tbody>tr>th:first-of-type,
	.card-body.p-0 .table thead>tr>td:first-of-type,
	.card-body.p-0 .table thead>tr>th:first-of-type {
		padding-left: 0.3rem;
	}

	.card-body.p-0 #list-content .table tbody>tr>td:last-of-type,
	.card-body.p-0 #list-content .table tbody>tr>th:last-of-type,
	.card-body.p-0 #list-content .table thead>tr>td:last-of-type,
	.card-body.p-0 #list-content .table thead>tr>th:last-of-type {
		padding-right: 0.7rem;
	}

	.card-body.p-0 #list-content .table tbody>tr>td:first-of-type,
	.card-body.p-0 #list-content .table tbody>tr>th:first-of-type,
	.card-body.p-0 #list-content .table thead>tr>td:first-of-type,
	.card-body.p-0 #list-content .table thead>tr>th:first-of-type {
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

	.bg-aliceblue {
		background: aliceblue;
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
		background: rgba(9, 30, 66, .04);
		margin-right: 15px;
		font-family: sans-serif;
	}

	.border-none {
		border: none;
	}

	.img-circle-sm {
		width: 32px;
		height: 32px;
		border-radius: 10px;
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

	.bg-blink {
		animation-name: blink;
		animation-duration: 2s;
		animation-timing-function: ease-in;
		animation-iteration-count: Infinite;
	}

	@keyframes blink {
		0% {
			background: #01ff70;
		}

		50% {
			background: white;
		}

		100% {
			background: #01ff70;
		}
	}

	.alert-danger {
		color: white;
		-webkit-animation: danger 1000ms infinite;
		-moz-animation: danger 1000ms infinite;
		-o-animation: danger 1000ms infinite;
		animation: danger 1000ms infinite;
	}

	@-webkit-keyframes danger {
		0% {
			background-color: #f86d7a;
			-webkit-box-shadow: 0 0 3px #f86d7a;
		}

		50% {
			background-color: #dc3545;
			-webkit-box-shadow: 0 0 20px #dc3545;
		}

		100% {
			background-color: #f86d7a;
			-webkit-box-shadow: 0 0 3px #f86d7a;
		}
	}

	@-moz-keyframes danger {
		0% {
			background-color: #f86d7a;
			-moz-box-shadow: 0 0 3px #f86d7a;
		}

		50% {
			background-color: #dc3545;
			-moz-box-shadow: 0 0 20px #dc3545;
		}

		100% {
			background-color: #f86d7a;
			-moz-box-shadow: 0 0 3px #f86d7a;
		}
	}

	@-o-keyframes danger {
		0% {
			background-color: #f86d7a;
			box-shadow: 0 0 3px #f86d7a;
		}

		50% {
			background-color: #dc3545;
			box-shadow: 0 0 20px #dc3545;
		}

		100% {
			background-color: #f86d7a;
			box-shadow: 0 0 3px #f86d7a;
		}
	}

	@keyframes danger {
		0% {
			background-color: #f86d7a;
			box-shadow: 0 0 3px #f86d7a;
		}

		50% {
			background-color: #dc3545;
			box-shadow: 0 0 20px #dc3545;
		}

		100% {
			background-color: #f86d7a;
			box-shadow: 0 0 3px #f86d7a;
		}
	}

	.alert-warning {
		color: white;
		-webkit-animation: warning 1000ms infinite;
		-moz-animation: warning 1000ms infinite;
		-o-animation: warning 1000ms infinite;
		animation: warning 1000ms infinite;
	}

	@-webkit-keyframes warning {
		0% {
			background-color: #ffd660;
			-webkit-box-shadow: 0 0 3px #ffd660;
		}

		50% {
			background-color: #ffc008;
			-webkit-box-shadow: 0 0 20px #ffc008;
		}

		100% {
			background-color: #ffd660;
			-webkit-box-shadow: 0 0 3px #ffd660;
		}
	}

	@-moz-keyframes warning {
		0% {
			background-color: #ffd660;
			-moz-box-shadow: 0 0 3px #ffd660;
		}

		50% {
			background-color: #ffc008;
			-moz-box-shadow: 0 0 20px #ffc008;
		}

		100% {
			background-color: #ffd660;
			-moz-box-shadow: 0 0 3px #ffd660;
		}
	}

	@-o-keyframes warning {
		0% {
			background-color: #ffd660;
			box-shadow: 0 0 3px #ffd660;
		}

		50% {
			background-color: #ffc008;
			box-shadow: 0 0 20px #ffc008;
		}

		100% {
			background-color: #ffd660;
			box-shadow: 0 0 3px #ffd660;
		}
	}

	@keyframes warning {
		0% {
			background-color: #ffd660;
			box-shadow: 0 0 3px #ffd660;
		}

		50% {
			background-color: #ffc008;
			box-shadow: 0 0 20px #ffc008;
		}

		100% {
			background-color: #ffd660;
			box-shadow: 0 0 3px #ffd660;
		}
	}

	.ffSystemUi {
		font-family: system-ui;
	}

	.tr-active {
		background: aquamarine !important;
		font-weight: 800;
	}
</style>
<section class="content">
	<div class="container-fluid p-0">
		<div class="row">
			<div class="col-sm-12 p-0">
				<div class="card shadow-none">
					<div class="card-header fixedHeader ffRoboto border-bottom" id="header-list">
						<?php echo form_open($this->uri->uri_string(), 'id="form-filter" class="form-horizontal form-validation" '); ?>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn btn-sm btn-default reload-list" title="Muat Ulang"><i class="fa fa-refresh"></i> Refresh</button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn btn-sm btn-default add-list" title="Buat Surat Tugas"><i class="fa fa-plus"></i> Tambah</button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<div class="dropdown">
								<button class="btn btn-sm btn-default dropdown-toggle" type="button" id="filterDropdown" aria-haspopup="true" aria-expanded="false">
									<i class="fa fa-filter"></i> Filter
								</button>
								<div class="dropdown-menu p-3" aria-labelledby="filterDropdown" style="min-width: 480px; display:none;right: inherit;">
									<div class="row fs14">
										<div class="col-sm-6 mb-2">
											<label class="d-block mb-1">Pelaksana</label>
											<?= form_dropdown('pelaksana', $list_pelaksana, set_value('pelaksana', isset($default['pelaksana']) ? $default['pelaksana'] : $pelaksana), '', "id='pelaksana' class='form-control form-control-sm select2 w-100'") ?>
										</div>
										<div class="col-sm-6 mb-2">
											<label class="d-block mb-1">Tim Kerja</label>
											<?= form_dropdown('pelaksana_bidang_id', $list_tim_kerja, set_value('pelaksana_bidang_id', isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id), '', "id='pelaksana_bidang_id' class='form-control form-control-sm select2 w-100'") ?>
										</div>
										<div class="col-sm-6 mb-2">
											<label class="d-block mb-1">Tipe</label>
											<?= form_dropdown('tipe_id', $list_tipe, set_value('tipe_id', isset($default['tipe_id']) ? $default['tipe_id'] : $tipe_id), '', "id='tipe_id' class='form-control form-control-sm select2 w-100'") ?>
										</div>
										<div class="col-sm-6 mb-2">
											<label class="d-block mb-1">Sub Tipe</label>
											<?= form_dropdown('tipe_sub_id', $list_sub_tipe, set_value('tipe_sub_id', isset($default['tipe_sub_id']) ? $default['tipe_sub_id'] : $tipe_sub_id), '', "id='sub_tipe_id' class='form-control form-control-sm select2 w-100'") ?>
										</div>
										<div class="col-sm-6 mb-2">
											<label class="d-block mb-1">Pegawai</label>
											<?= form_dropdown('pegawai_id', $list_pegawai, set_value('pegawai_id', isset($default['pegawai_id']) ? $default['pegawai_id'] : $pegawai_id), '', "id='pegawai_id' class='form-control form-control-sm select2 w-100'") ?>
										</div>
										<div class="col-sm-6 mb-2">
											<label class="d-block mb-1">Program Prioritas</label>
											<?= form_dropdown('program_prioritas', $list_program_prioritas, set_value('program_prioritas', isset($default['program_prioritas']) ? $default['program_prioritas'] : $program_prioritas), '', "id='program_prioritas' class='form-control form-control-sm select2 w-100'") ?>
										</div>
										<div class="col-sm-6 mb-2">
											<label class="d-block mb-1">Jenis Anggaran</label>
											<?= form_dropdown('jenis_anggaran', $list_sppd_anggaran, set_value('jenis_anggaran', isset($default['jenis_anggaran']) ? $default['jenis_anggaran'] : $jenis_anggaran), '', "id='jenis_anggaran' class='form-control form-control-sm select2 w-100'") ?>
										</div>
										<div class="col-sm-6 mb-2">
											<label class="d-block mb-1">Tanggal Penugasan</label>
											<div class="input-group date">
												<input type="text" name="tanggal" id="tanggal" value="<?= date('m/01/Y') ?> - <?= date('m/t/Y') ?>" class="form-control form-control-sm" placeholder="Tanggal Penugasan" />
												<div class="input-group-append">
													<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
												</div>
											</div>
										</div>
										<div class="col-sm-12 mb-2">
											<label class="d-block mb-1">Pencarian</label>
											<input search="text" name="search_value" class="form-control form-control-sm" id="search" autocomplete="off" placeholder="Silahkan cari disini" />
										</div>
									</div>
									<div class="d-flex justify-content-between mt-2">
										<button type="button" class="btn btn-sm btn-primary apply-filter"><i class="fa fa-check"></i> Terapkan</button>
										<button type="button" class="btn btn-sm btn-default export-excel" title="Export Excel"><i class="fa fa-file-excel-o"></i> Export</button>
									</div>
								</div>
							</div>
						</div>
						<?php echo form_close(); ?>
					</div>
					<div class="card-header fixedHeader ffRoboto border-bottom dnone" id="header-detail">
						<div class="form-group d-inline-flex mr-1 mb-0">
							<button type="button" class="btn btn-sm rounded-pill btn-default back-list" title="Kembali"><i class="fa fa-arrow-left"></i></button>
						</div>
						<div class="form-group d-inline-flex mr-1 mb-0">
							<button type="button" class="btn btn-sm rounded-pill btn-default reload-detail" title="Muat Ulang"><i class="fa fa-refresh"></i></button>
						</div>
						<div class="form-group d-inline-flex mr-1 mb-0">
							<button type="button" class="btn btn-sm rounded-pill btn-default cetak-surat-tugas" title="Cetak Surat Tugas"><i class="fa fa-print"></i></button>
						</div>
						<div class="form-group d-inline-flex mr-1 mb-0">
							<button type="button" class="btn btn-sm rounded-pill btn-default share-surat-tugas" title="Share Link Invitation"><i class="fa fa-share-alt"></i></button>
						</div>
						<div class="form-group d-inline-flex mr-1 mb-0">
							<button type="button" class="btn btn-sm rounded-pill btn-default detail-surat-tugas" title="Rincian Surat Tugas"><i class="fa fa-search"></i></button>
						</div>
						<!-- <div class="form-group d-inline-flex mr-1 mb-0">
							<button type="button" class="btn btn-sm rounded-pill btn-default" title="Export Excel"><i class="fa fa-file-excel-o"></i></button>
						</div> -->
						<span class="dnone space-delete-surat-tugas">
							<div class="form-group d-inline-flex mr-1 mb-0">
								<button type="button" class="btn btn-sm rounded-pill btn-default delete-surat-tugas" title="Hapus"><i class="fa fa-trash"></i></button>
							</div>
						</span>
						<span class="dnone space-save-st">
							<div class="form-group d-inline-flex mr-1 mb-0">
								<button type="button" class="btn btn-sm rounded-pill btn-default px-3 save-st" title="Simpan Perubahan">Simpan Perubahan <i class="fa fa-check"></i></button>
							</div>
						</span>
						<span class="dnone space-ajukan-st">
							<div class="form-group d-inline-flex mr-1 mb-0">
								<button type="button" class="btn btn-sm rounded-pill btn-warning px-3 ajukan-st" title="Ajukan Surat Tugas">Ajukan Surat Tugas <i class="fa fa-share"></i></button>
							</div>
						</span>
						<span class="dnone space-tolak-st">
							<div class="form-group d-inline-flex mr-1 mb-0">
								<button type="button" class="btn btn-sm rounded-pill btn-danger px-3 tolak-st" title="Tolak Surat Tugas">Tolak Surat Tugas <i class="fa fa-times"></i></button>
							</div>
						</span>
						<span class="dnone space-terima-st">
							<div class="form-group d-inline-flex mr-1 mb-0">
								<button type="button" class="btn btn-sm rounded-pill btn-success px-3 terima-st" title="Terima Surat Tugas">Terima Surat Tugas <i class="fa fa-check"></i></button>
							</div>
						</span>
						<span class="dnone space-unlock-st">
							<div class="form-group d-inline-flex mr-1 mb-0">
								<button type="button" class="btn btn-sm rounded-pill btn-warning px-3 unlock-st" title="Buka Surat Tugas">Unlock <i class="fa fa-lock"></i></button>
							</div>
						</span>
						<span class="dnone space-ajukan-spd">
							<div class="form-group d-inline-flex mr-1 mb-0">
								<button type="button" class="btn btn-sm rounded-pill btn-success px-3 ajukan-spd" title="Ajukan SPPD">Ajukan SPPD <i class="fa fa-share"></i></button>
							</div>
						</span>
						<div class="form-group d-inline-flex mb-0 float-right">
							<button type="button" class="btn btn-sm btn-default border-0 rounded-pill px-3" title="Status Surat Tugas"><i class="fa fa-opencart"></i> <span class="status-surat-tugas fw400" style="font-family: system-ui;">Status</span></button>
						</div>
						<div class="form-group d-inline-flex mb-0 float-right space-reminder">

						</div>
					</div>
					<div class="card-header fixedHeader ffRoboto border-bottom dnone" id="header-detail-sub">
						<div class="form-group d-inline-flex mr-1 mb-0">
							<button type="button" class="btn btn-sm rounded-pill btn-default back-detail" title="Kembali"><i class="fa fa-arrow-left"></i></button>
						</div>
					</div>
					<div class="card-body p-0">
						<div class="fs14" id="list-content"></div>
						<div class="dnone p-4" id="detail-content"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script src="https://cdn.jsdelivr.net/npm/qr-code-styling@1.5.0/lib/qr-code-styling.js"></script>
<script type="text/javascript">
	function loadListPenugasan() {
		var form = $('#form-filter')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('audit/manajemen/surat_tugas_list/') ?>",
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			beforeSend: function() {
				placeholderListPenugasan("list-content");
			},
			success: function(dt) {
				$('#list-content').html(dt);
			}
		});
	}

	function loadDetailPenugasan(internal_id) {
		if (internal_id == '') {
			loadListPenugasan();
		} else {
			$.ajax({
				url: '<?php echo site_url(); ?>audit/manajemen/surat_tugas_detail/' + btoa(internal_id),
				dataType: 'html',
				success: function(dt) {
					$('#list-content').hide();
					$('#detail-content').show();
					$('#detail-content').html(dt);
					$('#header-list').hide();
					$('#header-detail-sub').hide();
					$('#header-detail').show();
				}
			});
		}
	}

	function loadFormAddPenugasan(internal_plan_id) {
		if (internal_plan_id != '') {
			var send_url = '<?php echo site_url(); ?>audit/manajemen/surat_tugas_form/?plan_id=' + internal_plan_id;
		} else {
			var send_url = '<?php echo site_url(); ?>audit/manajemen/surat_tugas_form/';
		}
		$.ajax({
			url: send_url,
			dataType: 'html',
			beforeSend: function() {
				placeholderListPenugasan('list-content');
			},
			success: function(dt) {
				setTimeout(function() {
					$('#list-content').html(dt);
				}, 1000);
			}
		});
	}

	function loadFormAddLampiran(internal_id, kategori) {
		$.ajax({
			url: '<?php echo site_url(); ?>audit/manajemen/surat_tugas_lampiran_form/' + btoa(internal_id) + '/' + btoa(kategori),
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
			success: function(dt) {
				setTimeout(function() {
					$.unblockUI();
					$('#activator').html(dt);
				}, 500);
			}
		});
	}

	function loadModalPenugasan(internal_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>audit/manajemen/surat_tugas_modal/' + btoa(internal_id),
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

	function loadModalPenugasanPeserta(internal_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>audit/manajemen/surat_tugas_peserta/' + btoa(internal_id),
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

	function exportExcelPenugasan() {
		var form = $('#form-filter')[0];
		var data = new FormData(form);
		var periode = $('#tanggal').val();
		$.ajax({
			type: "POST",
			dataType: 'json',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('audit/manajemen/surat_tugas_excel') ?>",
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
				setTimeout(function() {
					$.unblockUI();
					var $a = $("<a>");
					$a.attr("href", dt.file);
					$("body").append($a);
					$a.attr("download", "Penugasan Periode " + periode + ".xls");
					$a[0].click();
					$a.remove();
				}, 500);
			}
		});
	}

	function deleteLampiran(internal_id, kategori, lampiran_id) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/surat_tugas_lampiran_delete') ?>',
			data: {
				internal_id: internal_id,
				kategori: kategori,
				lampiran_id: lampiran_id
			},
			dataType: 'json',
			success: function(dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
					loadSuratTugasLampiran(internal_id, kategori);
				}
			}
		});
	}

	function deletePenugasan(internal_id) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/surat_tugas_delete') ?>',
			data: {
				internal_id: internal_id
			},
			dataType: 'json',
			success: function(dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
					$('#list-content').show();
					$('#detail-content').hide();
					$('#detail-content').html('');
					$('#header-list').show();
					$('#header-detail').hide();
					loadListPenugasan();
				}
			}
		});
	}

	function changeFormatPenugasan(internal_id, format_st) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/change_format_st') ?>',
			data: {
				internal_id: internal_id,
				format_st: format_st
			},
			dataType: 'json',
			success: function(dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
					loadDetailPenugasan(internal_id);
				}
			}
		});
	}

	function changeFormatPenugasanGelar(internal_id, format_st_gelar) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/change_format_st_gelar') ?>',
			data: {
				internal_id: internal_id,
				format_st_gelar: format_st_gelar
			},
			dataType: 'json',
			success: function(dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
					loadDetailPenugasan(internal_id);
				}
			}
		});
	}

	function changeFormatPenugasanPeran(internal_id, format_st_peran) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/change_format_st_peran') ?>',
			data: {
				internal_id: internal_id,
				format_st_peran: format_st_peran
			},
			dataType: 'json',
			success: function(dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
					loadDetailPenugasan(internal_id);
				}
			}
		});
	}

	function saveSuratPenugasan() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var form = $('#form-surat-tugas')[0];
		var data = new FormData(form);
		var send_url = '<?php echo site_url(); ?>audit/manajemen/surat_tugas_save';
		$.ajax({
			type: "POST",
			dataType: 'json',
			enctype: 'multipart/form-data',
			url: send_url,
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			success: function(dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});
				loadDetailPenugasan(dt.internal_id)
			}
		});
	}

	function updateSuratPenugasan(kategori) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var internal_id = $('.internal_id').val();
		var surat_tugas_id = $('.surat_tugas_id').val();

		if (surat_tugas_id != '') {
			$.ajax({
				type: 'POST',
				url: '<?php echo site_url('/audit/manajemen/surat_tugas_update') ?>',
				data: {
					id: surat_tugas_id,
					internal_id: internal_id,
					kategori: kategori,
				},
				dataType: 'json',
				success: function(dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
					if (dt.status == 'success') {
						if (kategori == 'ajukan') {
							saveSuratPenugasan();
						}
						loadDetailPenugasan(internal_id);
					}
				}
			});
		} else {
			Toast.fire({
				icon: 'error',
				title: 'Ada kesalahan silahkan coba kembali'
			});
		}
	}

	function loadModalOpsiCetak(internal_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>audit/manajemen/surat_tugas_opsi_cetak/' + btoa(internal_id),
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

	function placeholderListPenugasan(id_content) {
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
		loading += '<div class="ph-col-12"></div>';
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
		$("#" + id_content + "").html(loading);
	}

	$(document).ready(function() {
		<?php
		if ($internal_plan_id != '') {
		?>
			loadFormAddPenugasan('<?= $internal_plan_id ?>');
		<?php
		} else if ($internal_id != '') {
		?>
			loadDetailPenugasan('<?= $internal_id ?>');
		<?php
		} else {
		?>
			loadListPenugasan();
		<?php
		}
		?>

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		// $('.select2').select2({dropdownAutoWidth: 'true'});	

		$('input[name="tanggal"]').daterangepicker({
			opens: 'left'
		});

		// $('#tipe_id').on('change', function() {
		// 	var tipe_id = $(this).val();
		// 	var html = '<option value="ALL">Sub Tipe Penugasan</option>';
		// 	$.ajax({
		// 		type: "POST",
		// 		url: "<?php echo site_url('/audit/manajemen/get_sub_tipe') ?>",
		// 		dataType: "json",
		// 		data: {
		// 			tipe_id: tipe_id
		// 		},
		// 		success: function(json) {
		// 			$.each(json, function(i, value) {
		// 				html += '<option value="' + value.id + '">' + value.nama + '</option>';
		// 			});
		// 			$('#sub_tipe_id').html(html);
		// 		},
		// 	});

		// 	loadListPenugasan();
		// });

		// $('#pelaksana').on('change', function() {
		// 	loadListPenugasan();
		// });

		// $('#pelaksana_bidang_id').on('change', function() {
		// 	loadListPenugasan();
		// });

		// $('#sub_tipe_id').on('change', function() {
		// 	loadListPenugasan();
		// });

		// $('#pegawai_id').on('change', function() {
		// 	loadListPenugasan();
		// });

		// $('#program_prioritas').on('change', function() {
		// 	loadListPenugasan();
		// });

		// $('#jenis_anggaran').on('change', function() {
		// 	loadListPenugasan();
		// });

		// $('#tanggal').on('change', function() {
		// 	loadListPenugasan();
		// });

		$('.reload-list').on('click', function() {
			loadListPenugasan();
		});

		$('.add-list').on('click', function() {
			loadFormAddPenugasan(null);
		});

		$('body').on('click', '.add-lampiran', function() {
			var internal_id = $(this).attr('id').split(':')[0];
			var kategori = $(this).attr('id').split(':')[1];
			loadFormAddLampiran(internal_id, kategori);
		});

		$('body').on('click', '.delete-lampiran', function(e) {
			var internal_id = $(this).attr('id').split(':')[0];
			var kategori = $(this).attr('id').split(':')[1];
			var lampiran_id = $(this).attr('id').split(':')[2];
			var setuju = confirm('Apakah anda yakin akan menghapus lampiran ini?');
			if (setuju == true) {
				deleteLampiran(internal_id, kategori, lampiran_id);
			}
			e.preventDefault();
		});

		$('body').on('click', '.reload-detail', function() {
			var internal_id = $('.internal_id').val();
			loadDetailPenugasan(internal_id);
		});

		$('body').on('click', '.back-detail', function() {
			var internal_id = $('.internal_id').val();
			loadDetailPenugasan(internal_id);
		});

		$('body').on('click', '.change-format', function(e) {
			var internal_id = $(this).attr('id').split(':')[0];
			var format = $(this).attr('id').split(':')[1];
			var formatName = $(this).attr('id').split(':')[2];
			var setuju = confirm('Apakah anda yakin akan diubah ke ' + formatName + '?');
			if (setuju == true) {
				changeFormatPenugasan(internal_id, format);
			}
			e.preventDefault();
		});

		$('body').on('click', '.change-format-gelar', function(e) {
			var internal_id = $(this).attr('id').split(':')[0];
			var format = $(this).attr('id').split(':')[1];
			var formatName = $(this).attr('id').split(':')[2];
			var setuju = confirm('Apakah anda yakin akan diubah ke ' + formatName + '?');
			if (setuju == true) {
				changeFormatPenugasanGelar(internal_id, format);
			}
			e.preventDefault();
		});

		$('body').on('click', '.change-format-peran', function(e) {
			var internal_id = $(this).attr('id').split(':')[0];
			var format = $(this).attr('id').split(':')[1];
			var formatName = $(this).attr('id').split(':')[2];
			var setuju = confirm('Apakah anda yakin akan diubah ke ' + formatName + '?');
			if (setuju == true) {
				changeFormatPenugasanPeran(internal_id, format);
			}
			e.preventDefault();
		});

		$('body').on('click', '.cetak-surat-tugas', function() {
			var internal_id = $('.internal_id').val();
			loadModalOpsiCetak(internal_id);
		});

		$('body').on('click', '.share-surat-tugas', function() {
			copyClipboard();
		});

		$('body').on('click', '.detail-surat-tugas', function() {
			var internal_id = $('.internal_id').val();
			loadModalPenugasan(internal_id);
		});

		$('body').on('click', '.open-peserta-st', function() {
			var internal_id = $(this).attr('id');
			loadModalPenugasanPeserta(internal_id);
		});

		// $('body').on('dblclick', '.open-tab-st', function() {
		// 	var internal_id = $(this).attr("id");
		// 	var url = '<?= site_url() ?>audit/manajemen/surat_tugas/?internal_id='+internal_id;
		// 	window.open(url, '_blank').focus();
		// });

		$('body').on('click', '.open-modal-st', function() {
			var internal_id = $(this).attr('id');
			loadModalPenugasan(internal_id);
		});

		$('body').on('click', '.export-excel', function() {
			exportExcelPenugasan();
		});

		$('body').on('click', '.delete-surat-tugas', function(e) {
			var internal_id = $('.internal_id').val();
			if (internal_id != '') {
				var setuju = confirm('Apakah anda yakin akan menghapus penugasan ini?');
				if (setuju == true) {
					deletePenugasan(internal_id);
				}
			} else {
				Toast.fire({
					icon: 'error',
					title: 'Gagal menghapus penugasan'
				});
			}
			e.preventDefault();
		});

		$('body').on('click', '.open-detail-st', function() {
			// var internal_id = $(this).attr("id");
			// loadDetailPenugasan(internal_id);
			var internal_id = $(this).attr("id");
			var url = '<?= site_url() ?>audit/manajemen/surat_tugas/?internal_id=' + internal_id;
			window.open(url, '_blank').focus();
		});

		$('body').on('click', '.save-st', function(e) {
			var internal_id = $('.internal_id').val();
			var setuju = confirm('Apakah anda yakin akan data sudah benar?');
			if (setuju == true) {
				saveSuratPenugasan();
			}
			e.preventDefault();
		});

		$('body').on('click', '.ajukan-st', function(e) {
			var kategori = 'ajukan';
			var setuju = confirm('Apakah anda yakin akan data sudah benar?');
			if (setuju == true) {
				updateSuratPenugasan(kategori);
			}
			e.preventDefault();
		});

		$('body').on('click', '.tolak-st', function(e) {
			var kategori = 'tolak';
			var setuju = confirm('Apakah anda yakin akan menolak penugasan ini?');
			if (setuju == true) {
				updateSuratPenugasan(kategori);
			}
			e.preventDefault();
		});

		$('body').on('click', '.terima-st', function(e) {
			var kategori = 'terima';
			var setuju = confirm('Apakah anda yakin akan menyetujui penugasan ini?');
			if (setuju == true) {
				updateSuratPenugasan(kategori);
			}
			e.preventDefault();
		});

		$('body').on('click', '.unlock-st', function(e) {
			var kategori = 'unlock';
			var setuju = confirm('Apakah anda yakin akan membuka penugasan ini kembali?');
			if (setuju == true) {
				updateSuratPenugasan(kategori);
			}
			e.preventDefault();
		});

		$('body').on('click', '.ajukan-spd', function(e) {
			var kategori = 'ajukan_spd';
			var setuju = confirm('Apakah anda yakin akan data sudah benar?');
			if (setuju == true) {
				updateSuratPenugasan(kategori);
			}
			e.preventDefault();
		});

		$('body').on('click', '.back-list', function() {
			var internal_id = $(".internal_id").val();
			$('#list-content').show();
			$('#detail-content').hide();
			$('#detail-content').html('');
			$('#header-list').show();
			$('#header-detail').hide();
			loadListPenugasan();


			if (internal_id != '') {
				setTimeout(function() {
					$('html, body').animate({
						scrollTop: $(".header-st-" + internal_id).offset().top + (-130)
					}, 1000);

					$('.header-st-' + internal_id).addClass('bg-blink');
					setTimeout(function() {
						$('.header-st-' + internal_id).removeClass('bg-blink');
					}, 2000);
				}, 2000);
			}
		});

		$('body').on('click', '.apply-filter', function() {
			loadListPenugasan();
			$('#filterDropdown').trigger('click');
			$('#header-list .dropdown-menu').removeClass('show').hide();
			$('#header-list .dropdown-toggle').removeClass('active');
		});

		// Toggle manual dropdown filter (hindari auto-close)
		var $menu = $('#header-list .dropdown-menu');
		$('#filterDropdown').on('click', function(e){
			e.preventDefault(); e.stopPropagation();
			var isOpen = $menu.hasClass('show');
			if (isOpen){ $menu.removeClass('show').hide(); }
			else { $menu.addClass('show').show(); }
		});
		// Jangan tutup saat klik di luar; abaikan penutupan otomatis
		$(document).on('click', function(e){
			// no action -> menjaga tetap terbuka
		});
		// Klik tombol Terapkan/Export tetap bekerja tanpa menutup menu
		$('body').on('click','.apply-filter, .export-excel', function(e){ e.stopPropagation(); });
		// Inisiasi select2 agar dropdown muncul di dalam menu
		if ($.fn.select2) {
			$('#header-list .select2').select2({ dropdownAutoWidth: true, width: '100%', dropdownParent: $menu });
		}
	});
</script>