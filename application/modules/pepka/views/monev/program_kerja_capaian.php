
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
	.modal-dialog {
		width: 100%;
		height: 100%;
		margin: 0;
		padding: 0;
		max-width: none;
	}

	.modal-content {
		height: auto;
		min-height: 100%;
		border-radius: 0;
	}

	.modal-header-fix {
		position: fixed;
		z-index: 100;
		background: white;
		width: 100%;
		font-weight: 800;
		font-family: system-ui;
	}

	.sidebar_custom_left {
		position: fixed;
		overflow: auto;
		top: 0;
		left: -650px;
		z-index: 9999;
		height: 100%;
		width: auto;
		max-width: 375px;
		transition: all 0.15s ease-out;
		background: #445485;
		color: white;
		padding: 0px;
		box-sizing: border-box;
		border-right: 1px solid #ccc;
	}

	.is-shift-sidebar-left {
		left: 0;
	}
	.is-shift-content-left {
		left: 300px;
	}

	.dnone {
		display:none;
	}
</style>
<style>
    .table-container {
        max-width: 100%;
        max-height: 90vh; /* Ubah sesuai kebutuhan */
        overflow-y: auto;
    }

    .table-container table {
        width: 100%;
        border-collapse: collapse;
    }

    .table-container thead th {
        position: -webkit-sticky; /* Safari */
        position: sticky;
        font-weight: 800;
        background-image: -webkit-linear-gradient(top, #ffffff, #e0e0e0);
        top: 0;
        z-index: 1;
    }
</style>
<?php
$list_kategori = array(
	'out' => 'Diluar Tanggal Periode', 
	'in'  => 'Sesuai Tanggal Periode', 
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-8">
				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<div class="form-group d-inline-flex mr-2 mb-0">
							<div class="input-group date" id="tanggal_awal_all" data-target-input="nearest">
								<input type="text" value="<?=$tanggal_awal?>" name="tanggal_awal" class="form-control form-control-sm tanggal_awal_all datetimepicker-input" data-target="#tanggal_awal_all" placeholder="Tanggal Awal" style="width: 120px !important;"/>
								<div class="input-group-append" data-target="#tanggal_awal_all" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<div class="input-group date" id="tanggal_akhir_all" data-target-input="nearest">
								<input type="text" value="<?=$tanggal_akhir?>" name="tanggal_akhir" class="form-control form-control-sm tanggal_akhir_all datetimepicker-input" data-target="#tanggal_akhir_all" placeholder="Tanggal Akhir" style="width: 120px !important;"/>
								<div class="input-group-append" data-target="#tanggal_akhir_all" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
						<div class="form-group d-inline-flex ml-2 mb-0 float-right">
							<button type="button" class="btn fs14 btn-sm btn-default cari-all" title="Cari"><i class="fa fa-search"></i> Cari</button>
						</div>
					</div>
				</div>
				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<h5 class="fw800 ffSystemUi mb-0"><i class="fa fa-angle-double-right mr-2"></i>Pelaksanaan Kegiatan</h5>
					</div>
					<div class="card-body">
						<div class="fs14" id="list-content-all"></div>
					</div>
				</div>

				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<h5 class="fw800 ffSystemUi mb-0"><i class="fa fa-angle-double-right mr-2"></i>Pelaksanaan Peningkatan Kualitas SDM</h5>
					</div>
					<div class="card-body">
						<div class="fs14" id="list-content-sdm"></div>
					</div>
				</div>

				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<h5 class="fw800 ffSystemUi mb-0"><i class="fa fa-angle-double-right mr-2"></i>Pelaksanaan Tata Kelola</h5>
					</div>
					<div class="card-body">
						<div class="fs14" id="list-content-takel"></div>
					</div>
				</div>
			</div>

			<div class="col-sm-4">
				
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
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

	function loadListALL(tanggal_awal, tanggal_akhir) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_all',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
			},
			beforeSend: function() {
				placeholderListPenugasan("list-content-all");
			},
			success: function(dt) {
				$('#list-content-all').html(dt);
			}
		});
	}

	function loadListSDM(tanggal_awal, tanggal_akhir, div) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_sdm',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
			},
			beforeSend: function() {
				placeholderListPenugasan("list-content-"+div);
			},
			success: function(dt) {
				$('#list-content-'+div).html(dt);
			}
		});
	}

	function loadListTakel(tanggal_awal, tanggal_akhir, div) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_takel',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
			},
			beforeSend: function() {
				placeholderListPenugasan("list-content-"+div);
			},
			success: function(dt) {
				$('#list-content-'+div).html(dt);
			}
		});
	}

	function loadDetailTarget(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_target',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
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

	function loadDetailTargetSDM(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_target_sdm',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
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

	function loadDetailTargetTakel(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, sub_detail_ro) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_target_takel',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
				sub_detail_ro: sub_detail_ro, 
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

	function loadDetailTargetSubkomponen(tanggal_awal, tanggal_akhir, subkomponen) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_target_subkomponen',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				subkomponen: subkomponen, 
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

	function loadDetailRealisasiRencana(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_realisasi_rencana',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
				kategori: kategori, 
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

	function loadDetailSDMRencana(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_sdm_rencana',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
				kategori: kategori, 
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

	function loadDetailTakelRencana(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, sub_detail_ro) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_takel_rencana',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
				kategori: kategori, 
				sub_detail_ro: sub_detail_ro, 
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

	function loadDetailRealisasiST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, tipe) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_realisasi_st',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
				kategori: kategori, 
				kode_pkpt: kode_pkpt, 
				tipe: tipe, 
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

	function loadDetailSDMST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, tipe) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_sdm_st',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
				kategori: kategori, 
				kode_pkpt: kode_pkpt, 
				tipe: tipe, 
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

	function loadDetailTakelST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, sub_detail_ro, tipe) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_takel_st',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
				kategori: kategori, 
				kode_pkpt: kode_pkpt, 
				sub_detail_ro: sub_detail_ro, 
				tipe: tipe, 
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

	function loadDetailRealisasiSubkomponen(tanggal_awal, tanggal_akhir, subkomponen) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_realisasi_subkomponen',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				subkomponen: subkomponen, 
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

	$(document).ready(function () {
		loadListALL('<?=$tanggal_awal?>','<?=$tanggal_akhir?>');
		loadListSDM('<?=$tanggal_awal?>','<?=$tanggal_akhir?>', 'sdm');
		loadListTakel('<?=$tanggal_awal?>','<?=$tanggal_akhir?>', 'takel');

		$('#tanggal_awal_all').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir_all').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_awal_sdm').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir_sdm').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_awal_takel').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir_takel').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('body').on('click', '.cari-all', function(e) {
			var tanggal_awal  = $('.tanggal_awal_all').val();
			var tanggal_akhir = $('.tanggal_akhir_all').val();
			loadListALL(tanggal_awal, tanggal_akhir);
			loadListSDM(tanggal_awal, tanggal_akhir, 'sdm');
			loadListTakel(tanggal_awal, tanggal_akhir, 'takel');
			e.preventDefault();
		});

		$('body').on('click', '.action-target-all', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			loadDetailTarget(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id);
			e.preventDefault();
		});

		$('body').on('click', '.action-target-sdm', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			loadDetailTargetSDM(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id);
			e.preventDefault();
		});

		$('body').on('click', '.action-target-takel', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var sub_detail_ro 		= $(this).attr('id').split(':')[4];
			loadDetailTargetTakel(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, sub_detail_ro);
			e.preventDefault();
		});

		$('body').on('click', '.action-target-subkomponen', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var subkomponen         = $(this).attr('id').split(':')[2];
			loadDetailTargetSubkomponen(tanggal_awal, tanggal_akhir, subkomponen);
			e.preventDefault();
		});

		$('body').on('click', '.action-realisasi-rencana', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			loadDetailRealisasiRencana(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori);
			e.preventDefault();
		});

		$('body').on('click', '.action-sdm-rencana', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			loadDetailSDMRencana(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori);
			e.preventDefault();
		});

		$('body').on('click', '.action-takel-rencana', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			var sub_detail_ro 		= $(this).attr('id').split(':')[5];
			loadDetailTakelRencana(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, sub_detail_ro);
			e.preventDefault();
		});

		$('body').on('click', '.action-realisasi-st', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			var kode_pkpt 			= $(this).attr('id').split(':')[5];
			var tipe 			    = 'ST';
			loadDetailRealisasiST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, tipe);
			e.preventDefault();
		});

		$('body').on('click', '.action-sdm-st', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			var kode_pkpt 			= $(this).attr('id').split(':')[5];
			var tipe 			    = 'ST';
			loadDetailSDMST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, tipe);
			e.preventDefault();
		});

		$('body').on('click', '.action-takel-st', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			var kode_pkpt 			= $(this).attr('id').split(':')[5];
			var sub_detail_ro 		= $(this).attr('id').split(':')[6];
			var tipe 			    = 'ST';
			loadDetailTakelST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, sub_detail_ro, tipe);
			e.preventDefault();
		});

		$('body').on('click', '.action-realisasi-st-non', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			var kode_pkpt 			= $(this).attr('id').split(':')[5];
			var tipe 			    = 'NON';
			loadDetailRealisasiST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, tipe);
			e.preventDefault();
		});

		$('body').on('click', '.action-sdm-st-non', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			var kode_pkpt 			= $(this).attr('id').split(':')[5];
			var tipe 			    = 'NON';
			loadDetailSDMST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, tipe);
			e.preventDefault();
		});

		$('body').on('click', '.action-takel-st-non', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			var kode_pkpt 			= $(this).attr('id').split(':')[5];
			var sub_detail_ro 		= $(this).attr('id').split(':')[6];
			var tipe 			    = 'NON';
			loadDetailTakelST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, sub_detail_ro, tipe);
			e.preventDefault();
		});

		$('body').on('click', '.action-realisasi-st-laporan', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			var kode_pkpt 			= $(this).attr('id').split(':')[5];
			var tipe 			    = 'LAPORAN';
			loadDetailRealisasiST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, tipe);
			e.preventDefault();
		});

		$('body').on('click', '.action-sdm-st-laporan', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			var kode_pkpt 			= $(this).attr('id').split(':')[5];
			var tipe 			    = 'LAPORAN';
			loadDetailSDMST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, tipe);
			e.preventDefault();
		});

		$('body').on('click', '.action-takel-st-laporan', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var pelaksana_id        = $(this).attr('id').split(':')[2];
			var pelaksana_bidang_id = $(this).attr('id').split(':')[3];
			var kategori 			= $(this).attr('id').split(':')[4];
			var kode_pkpt 			= $(this).attr('id').split(':')[5];
			var sub_detail_ro 		= $(this).attr('id').split(':')[6];
			var tipe 			    = 'LAPORAN';
			loadDetailTakelST(tanggal_awal, tanggal_akhir, pelaksana_id, pelaksana_bidang_id, kategori, kode_pkpt, sub_detail_ro, tipe);
			e.preventDefault();
		});

		$('body').on('click', '.action-realisasi-subkomponen', function(e) {
			var tanggal_awal        = $(this).attr('id').split(':')[0];
			var tanggal_akhir       = $(this).attr('id').split(':')[1];
			var subkomponen         = $(this).attr('id').split(':')[2];
			loadDetailRealisasiSubkomponen(tanggal_awal, tanggal_akhir, subkomponen);
			e.preventDefault();
		});
	});
</script>