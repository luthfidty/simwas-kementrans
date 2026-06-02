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
	.sidebar-dark-dark .nav-sidebar>.nav-item>.nav-link.active, .sidebar-light-dark .nav-sidebar>.nav-item>.nav-link.active {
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
	.select2-selection__rendered{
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
		border-top: 1px solid #808080;
		border-bottom: 1px solid #808080;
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

	.bg-blink{	
		animation-name:blink;
		animation-duration:2s;
		animation-timing-function:ease-in;
		animation-iteration-count:Infinite;
	}

	@keyframes blink{
		0%{background:#01ff70;}
		50%{background:white;}
		100%{background:#01ff70;}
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
							<button type="button" class="btn btn-sm btn-default reload-list" title="Muat Ulang"><i class="fa fa-refresh"></i></button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn btn-sm btn-default add-list" title="Buat Surat Tugas"><i class="fa fa-plus"></i></button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('pelaksana',$list_pelaksana,set_value('pelaksana',isset($default['pelaksana']) ? $default['pelaksana'] : $pelaksana),'', "id='pelaksana' class='form-control-sm select2'")?>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('pelaksana_bidang_id',$list_tim_kerja,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='pelaksana_bidang_id' class='form-control-sm select2'")?>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('kategori_kegiatan',$list_kategori_kegiatan,set_value('kategori_kegiatan',isset($default['kategori_kegiatan']) ? $default['kategori_kegiatan'] : $kategori_kegiatan),'', "id='kategori_kegiatan' class='form-control-sm select2'")?>
						</div>
                        <div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('tanda_terima',$list_tanda_terima,set_value('tanda_terima',isset($default['tanda_terima']) ? $default['tanda_terima'] : $tanda_terima),'', "id='tanda_terima' class='form-control-sm select2'")?>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<div class="input-group date">
								<input type="text" name="tanggal" id="tanggal" value="<?=date('m/01/Y')?> - <?=date('m/t/Y')?>" class="form-control form-control-sm" placeholder="Tanggal Penugasan" style="width: 180px;"/>
								<div class="input-group-append">
									<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<input search="text" class="form-control form-control-sm search-data" id="search" autocomplete="off" placeholder="Silahkan cari disini" />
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
						<?php
						if ($akses) {
							?>
							<span class="space-delete-daftar-hadir">
								<div class="form-group d-inline-flex mr-1 mb-0">
									<button type="button" class="btn btn-sm rounded-pill btn-default delete-daftar-hadir" title="Hapus"><i class="fa fa-trash"></i></button>
								</div>
							</span>
							<?php
						}
						?>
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
	function loadListDaftarHadir() {
		var form = $('#form-filter')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('audit/manajemen/daftar_hadir_list2/') ?>",
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			beforeSend: function() {
				placeholderListDaftarHadir("list-content");
			},
			success: function(dt) {
				$('#list-content').html(dt);
			}
		});
	}

	function loadDetailDaftarHadir(daftar_hadir_id) {
		if (daftar_hadir_id == '') {
			loadListDaftarHadir();
		} else {
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/daftar_hadir_menu/'+btoa(daftar_hadir_id),
				dataType: 'html',
				success: function (dt) {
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

	function loadFormAddDaftarHadir() {
		var send_url = '<?php echo site_url();?>audit/manajemen/daftar_hadir_form2_modal/';
        $.ajax({
			url: send_url,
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
	}

	function deleteDaftarHadir(daftar_hadir_id) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/daftar_hadir_delete') ?>',
			data: {daftar_hadir_id: daftar_hadir_id},
			dataType: 'json',
			success: function (dt) {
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
					loadListDaftarHadir();
				}
			}
		});
	}

	function placeholderListDaftarHadir(id_content)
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
        <?php
		if ($daftar_hadir_id != '') {
			?>
			loadDetailDaftarHadir('<?=$daftar_hadir_id?>');
			<?php
		} else {
			?>
			loadListDaftarHadir();
			<?php
		}
		?>

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('input[name="tanggal"]').daterangepicker({
			opens: 'left'
		});
		
		$('#pelaksana').on('change', function() {
			loadListDaftarHadir();
		});

		$('#pelaksana_bidang_id').on('change', function() {
			loadListDaftarHadir();
		});

        $('#kategori_kegiatan').on('change', function() {
			loadListDaftarHadir();
		});

        $('#tanda_terima').on('change', function() {
			loadListDaftarHadir();
		});

		$('#tanggal').on('change', function() {
			loadListDaftarHadir();
		});

		$('.reload-list').on('click', function() {
			loadListDaftarHadir();
		});

		$('.add-list').on('click', function() {
			loadFormAddDaftarHadir();
		});

		$('body').on('click', '.reload-detail', function() {
			var daftar_hadir_id = $('.daftar_hadir_id').val();
			loadDetailDaftarHadir(daftar_hadir_id);
		});

		$('body').on('click', '.back-detail', function() {
			var daftar_hadir_id = $('.daftar_hadir_id').val();
			loadDetailDaftarHadir(daftar_hadir_id);
		});

		$('body').on('click', '.delete-daftar-hadir', function(e) {
			var daftar_hadir_id = $('.daftar_hadir_id').val();
			if (daftar_hadir_id != '') {
				var setuju = confirm('Apakah anda yakin akan menghapus daftar hadir ini?');
				if(setuju==true) {
					deleteDaftarHadir(daftar_hadir_id);
				}
			} else {
				Toast.fire({
					icon: 'error',
					title: 'Gagal menghapus daftar hadir'
				});
			}
			e.preventDefault();
		});

		$('body').on('click', '.open-detail-daftar-hadir', function() {
			var daftar_hadir_id = $(this).attr("id");
			var url = '<?=site_url()?>audit/manajemen/daftar_hadir/?id='+daftar_hadir_id;
			window.open(url, '_blank').focus();
		});

		$('body').on('click', '.back-list', function() {
			var daftar_hadir_id = $(".daftar_hadir_id").val();
			$('#list-content').show();
			$('#detail-content').hide();
			$('#detail-content').html('');
			$('#header-list').show();
			$('#header-detail').hide();
			loadListDaftarHadir();

			if (daftar_hadir_id != '') {
				setTimeout(function(){
					$('html, body').animate({
						scrollTop: $(".header-st-"+daftar_hadir_id).offset().top + (-130)
					}, 1000);

					$('.header-st-'+daftar_hadir_id).addClass('bg-blink');
					setTimeout(function(){
						$('.header-st-'+daftar_hadir_id).removeClass('bg-blink');
					}, 2000);
				}, 2000);
			}
		});
	});
</script>