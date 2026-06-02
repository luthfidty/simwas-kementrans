<style type="text/css">
	.tvalign {
		vertical-align: middle !important;
	}
	.cpointer {
		cursor: pointer;
	}
</style>

<div class="row">
	<div class="col-sm-12">
		<div class="card">
			<div class="card-header pb-0">
				<h3 class="card-title fs16 mb-0"><i class="fa fa-filter"></i> Filter</h3>
			</div>
			<div class="card-body">
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter"'); ?>
				<div class="row">
					<div class="col-md-2">
						<label for="tahun">Tahun</label>
                        <?=form_dropdown('tahun', $list_tahun, $tahun, '', 'id="tahun" class="form-control select2"')?>
					</div>
					<div class="col-sm-2">
						<label>&nbsp;</label>
						<button type="submit" class="btn btn-primary btn-md" name="cari" value="cari" style="width:100%;"><img id="loading-form-filter" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Cari</button>
					</div>
				</div>
				<?php echo form_close()?>
			</div>
		</div>
	</div>
	<div class="col-sm-12 mt-3">
		<div class="card">
			<div class="card-header pb-0">
				<h3 class="card-title fs16 mb-0"><i class="fa fa-list"></i> <?=$toolbar_title?></h3>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<div id="space-content"></div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="activator"></div>
<script type="text/javascript">
	function loadListPenghargaan() {
		var form = $('#form-filter')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: '<?php echo site_url();?>ewai/laporan/rekap_penghargaan_list',
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			beforeSend: function() {
				$("#loading-form-filter").show();
				loadPlaceholder('space-content');
			},
			success: function (html) {
				setTimeout(function() {
					$("#loading-form-filter").hide();
					$("#space-content").html(html);
				}, 500);
			},
			error: function() {
				$("#loading-form-filter").hide();
			},
		});
	}

	function loadPlaceholder(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12">';
		loading += '<div class="ph-item border-none m-0 p-0">';
		loading += '<div class="ph-col-12 mt-3">';
		loading += '<div class="ph-picture"></div>';
		loading += '<div class="ph-picture mt-0"></div>';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	var tanggal_awal  = document.querySelector("#tanggal_awal");
	var tanggal_akhir = document.querySelector("#tanggal_akhir");

	$(document).ready(function () {
		loadListPenghargaan();

		tanggal_awal.flatpickr({
			monthSelectorType: "static",
		});

		tanggal_akhir.flatpickr({
			monthSelectorType: "static",
		});

		$('#loading-form-filter').hide();

		$("#form-filter").on("submit", function (e) {
			e.preventDefault();
			loadListPenghargaan();
		});

		$('.select2').select2();
	});
</script>
