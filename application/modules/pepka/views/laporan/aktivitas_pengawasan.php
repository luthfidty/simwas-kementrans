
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
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-8">
				<h4 class="fw600"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?></h4>
				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<div class="form-group d-inline-flex mr-2 mb-0">
							<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
								<input type="text" value="<?=$tanggal_awal?>" name="tanggal_awal" class="form-control form-control-sm tanggal_awal datetimepicker-input" data-target="#tanggal_awal" placeholder="Tanggal Awal" style="width: 120px !important;"/>
								<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
								<input type="text" value="<?=$tanggal_akhir?>" name="tanggal_akhir" class="form-control form-control-sm tanggal_akhir datetimepicker-input" data-target="#tanggal_akhir" placeholder="Tanggal Akhir" style="width: 120px !important;"/>
								<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
						<div class="form-group d-inline-flex mb-0">
							<button type="button" class="btn fs14 btn-sm btn-default cari" title="Cari"><i class="fa fa-search"></i> Cari</button>
						</div>
					</div>
					<div class="card-body">
						<div class="fs14" id="list-content"></div>
					</div>
				</div>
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

	function loadListAktivitasPengawasan(tanggal_awal, tanggal_akhir) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/laporan/aktivitas_pengawasan_list',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
			},
			beforeSend: function() {
				placeholderListPenugasan("list-content");
			},
			success: function(dt) {
				$('#list-content').html(dt);
			}
		});
	}

	function loadDetailAktivitasPengawasan(tanggal_awal, tanggal_akhir, pelaksana_id, tipe_id) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/laporan/aktivitas_pengawasan_detail',
			dataType: 'html',
			data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				pelaksana_id: pelaksana_id, 
				tipe_id: tipe_id, 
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
		loadListAktivitasPengawasan('<?=$tanggal_awal?>','<?=$tanggal_akhir?>');

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('body').on('click', '.cari', function(e) {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			loadListAktivitasPengawasan(tanggal_awal, tanggal_akhir);
			e.preventDefault();
		});

        $('body').on('click', '.action-detail', function(e) {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			var pelaksana_id  = $(this).attr('id').split(':')[0];
			var tipe_id       = $(this).attr('id').split(':')[1];
			loadDetailAktivitasPengawasan(tanggal_awal, tanggal_akhir, pelaksana_id, tipe_id);
			e.preventDefault();
		});
	});
</script>