<style type="text/css">
	.tvalign {
		vertical-align: middle !important;
	}
	.cpointer {
		cursor: pointer;
	}
	.fixedElement {
		position:sticky;
		top:80px;
	}
</style>

<div class="row">
	<div class="col-sm-12">
		<div class="fixedElement">
			<div class="card">
				<div class="card-header mb-0">
					<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
				</div>
				<div class="card-body " style="padding-top: 0;">
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter"'); ?>
					<div class="row">
						<div class="col-md-2">
							<label for="tanggal_awal">Tanggal Awal</label>
							<input type="text" name="tanggal_awal" id="tanggal_awal" class="form-control tanggal_awal" value="<?=$tanggal_awal?>" name="tanggal_awal"/>
						</div>
						<div class="col-md-2">
							<label for="tanggal_akhir">Tanggal Akhir</label>
							<input type="text" class="form-control mb-2 tanggal_akhir" name="tanggal_akhir" value="<?=$tanggal_akhir?>" id="tanggal_akhir" />
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label>Kategori Diklat</label>
								<?=form_dropdown('kategori',$list_kategori,set_value('kategori',isset($default['kategori']) ? $default['kategori'] : $kategori),'', "id='kategori' class='form-control select2' style='width: 100%;'")?>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label>Pegawai</label>
								<?=form_dropdown('nip',$list_pegawai,set_value('nip',isset($default['nip']) ? $default['nip'] : $nip),'', "id='nip' class='form-control select2' style='width: 100%;'")?>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label>Satuan Kerja</label>
								<?=form_dropdown('satker',$list_satker,set_value('satker',isset($default['satker']) ? $default['satker'] : $satker),'', "id='satker' class='form-control select2' style='width: 100%;'")?>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label>Status</label>
								<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control select2' style='width: 100%;'")?>
							</div>
						</div>
						<div class="col-md-12">
							<!-- <label>&nbsp;</label> -->
							<button type="submit" class="btn btn-primary btn-block btn-md" name="cari" value="cari" style="width:100%;"><img id="loading-form-filter" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Cari</button>
						</div>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="row mt-3">
	<div class="col-sm-12">
		<div class="card">
			<div class="card-header pb-1">
				<h3 class="card-title fs16"><i class="fa fa-list"></i> <?=$toolbar_title?></h3>
			</div>
			<div class="card-body pt-0">
				<div id="space-content"></div>
			</div>
		</div>
	</div>
</div>
<div id="activator"></div>
<script type="text/javascript">
	function loadListDiklat() {
		// const Toast = Swal.mixin({
		// 	toast: true,
		// 	position: 'bottom-end',
		// 	showConfirmButton: false,
		// 	timer: 3000
		// });

		var form = $('#form-filter')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: '<?php echo site_url();?>ewai/laporan/monitoring_jp_list',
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
				// Toast.fire({
				// 	icon: 'error',
				// 	title: 'Terjadi kesalahan, silahkan coba kembali'
				// });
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
		loadListDiklat();

		tanggal_awal.flatpickr({
			monthSelectorType: "static",
		});

		tanggal_akhir.flatpickr({
			monthSelectorType: "static",
		});

		// $('#tanggal_awal').datepicker({
		// 	format: "yyyy-mm-dd",
		// 	autoclose: true
		// });

		// $('#tanggal_akhir').datepicker({
		// 	format: "yyyy-mm-dd",
		// 	autoclose: true
		// });

		$('#loading-form-filter').hide();

		$("#form-filter").on("submit", function (e) {
			e.preventDefault();
			loadListDiklat();
		});

		$('.select2').select2();

		$('body').on('click', '.open-detail', function() {
			var nip           = $(this).attr("id").split(":")[0];
			var kategori      = $(this).attr("id").split(":")[1];
			var nama_pegawai  = $(this).attr("id").split(":")[2];
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			var satker        = $('#satker').val();
			var status        = $('#status').val();

			$.ajax({
				url: '<?php echo site_url();?>ewai/laporan/monitoring_jp_detail',
				data: {
					nip: nip,
					nama_pegawai: nama_pegawai,
					tanggal_awal: tanggal_awal,
					tanggal_akhir: tanggal_akhir,
					kategori: kategori,
					satker: satker,
					status: status,
				},
				type: "POST",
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
	});
</script>
