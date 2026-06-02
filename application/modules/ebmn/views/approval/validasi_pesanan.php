<style type="text/css">
	.content-wrapper {
		background: #f8f8f8;
	}
	.card-shadow-none {
		box-shadow: none !important;
	}
	.card-shadow-none::-webkit-scrollbar {
		display: none;
	}
	.card-border-hover {
		cursor: pointer;
		color: grey;
	}
	.card-border-hover:hover {
		border: 1px solid #0194f3;
	}
	.tborder {
		border-top: none !important;
	}
	.tvalign {
		vertical-align: middle !important;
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
	article.breadcrumbs {
		display: none;
	}
	.fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
	.fcsecondary {
		color: #ff5e1f;
	}
	.bgsecondary {
		background: #ff5e1f;
	}
	.bgheader {
		background:#f7f9fa;
	}
	.card {
		box-shadow: 0 0 0px rgb(0 0 0 / 10%), 0 1px 5px rgb(0 0 0 / 20%);
	}
	.box-border {
		position: initial !important;
		border-bottom: 0px solid #cccccc;
		box-shadow: none;
		margin-bottom: 15px;
		border-radius: 0px !important;
	}
	.ellipsis {
		display: block !important;
		text-overflow: ellipsis;
		overflow: hidden;
		white-space: nowrap;
	}
	.img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 10px;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.card-header-title {
		position: absolute;
		bottom: 8px;
	}
	.datepicker-dropdown {
		margin-top: 58px;
	}
</style>
<section class="content ffRoboto fs14">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="card-header pl-0 pr-0 pb-2">
					<h3 class="card-title fw800 width-available">
						<span class="card-header-title">Silahkan pilih pengajuan pesanan dibawah ini untuk divalidasi</span>
						<div class="float-right">
							<input class="form-control form-control-sm" id="search" type="search" placeholder="Cari sesuatu disini ..." aria-label="Cari sesuatu disini ..." autocomplete="off">
						</div>
					</h3>
				</div>

				<div class="card card-shadow-none card-primary card-outline card-outline-tabs">
					<div class="card-header p-0 border-bottom-0">
						<ul class="nav nav-tabs" id="validasi-tab" role="tablist">
							<li class="nav-item">
								<a class="nav-link text-gray <?php if ($tabs == '') { echo 'active'; } ?>" id="validasi-list-tab" data-toggle="pill" href="#validasi-list" role="tab" aria-controls="validasi-list" aria-selected="<?php if ($tabs == '') { echo 'true'; } else { echo 'false'; } ?>"><img class="dnone loading-validasi" src="<?php echo base_url(); ?>loading.gif"/> Peminjaman/Pemakaian</a>
							</li>
							<li class="nav-item">
								<a class="nav-link text-gray <?php if ($tabs == 'pengembalian') { echo 'active'; } ?>" id="validasi-pengembalian-list-tab" data-toggle="pill" href="#validasi-pengembalian-list" role="tab" aria-controls="validasi-pengembalian-list" aria-selected="<?php if ($tabs == 'pengembalian') { echo 'true'; } else { echo 'false'; } ?>"><img class="dnone loading-validasi-pengembalian" src="<?php echo base_url(); ?>loading.gif"/> Pengembalian</a>
							</li>
						</ul>
					</div>
					<div class="card-body px-0 pb-0 pt-2" style="background: whitesmoke;">
						<div class="tab-content" id="validasi-tabContent">
							<div class="tab-pane fade <?php if ($tabs == '') { echo 'show active'; } ?>" id="validasi-list" role="tabpanel" aria-labelledby="validasi-list-tab" style="min-height:400px;">
								<div id="validasi-content"></div>
							</div>
							<div class="tab-pane fade <?php if ($tabs == 'pengembalian') { echo 'show active'; } ?>" id="validasi-pengembalian-list" role="tabpanel" aria-labelledby="validasi-pengembalian-list-tab" style="min-height:400px;">
								<div id="validasi-pengembalian-content"></div>
							</div>
						</div>
					</div>
					<!-- /.card -->
				</div>
			</div>
			<div class="col-sm-3">
				<div class="card">
					<div class="card-header p-3">
						<h3 class="card-title fs14"><i class="fa fa-filter fcprimary"></i> Filter :</h3>
					</div>
					<div class="card-body fs14 p-3">
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input tanggal_awal" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input tanggal_akhir" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Pegawai</label>
									<?=form_dropdown('pegawai_id',$list_pegawai,set_value('pegawai_id',isset($default['pegawai_id']) ? $default['pegawai_id'] : $pegawai_id),'', "id='pegawai_id' class='form-control form-control-sm select2 pegawai_id' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<button class="btn btn-default btn-sm fw800" type="button" value="cari" name="cari" id="cari" style="width:100%"><i class="fa fa-search"></i> Cari</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	function loadContent() 
	{
		var tanggal_awal  = $(".tanggal_awal").val();
		var tanggal_akhir = $(".tanggal_akhir").val();
		var pegawai_id    = $(".pegawai_id").val();

		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/approval/validasi_pesanan_content/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pegawai_id),
			dataType: 'html',
			beforeSend: function() {
				$('.loading-validasi').show();
				$('#validasi-list').block({ 
					css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff',
						fontSize:'22px'
					},
					message: 'Please Waiting ...'
				});
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading-validasi').hide();
					$('#validasi-list').unblock(); 
					$('#validasi-content').html(data);
				}, 500);
			},
		});
	}

	function loadContentPengembalian() 
	{
		var tanggal_awal  = $(".tanggal_awal").val();
		var tanggal_akhir = $(".tanggal_akhir").val();
		var pegawai_id    = $(".pegawai_id").val();

		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/approval/validasi_pesanan_content_pengembalian/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pegawai_id),
			dataType: 'html',
			beforeSend: function() {
				$('.loading-validasi-pengembalian').show();
				$('#validasi-list').block({ 
					css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff',
						fontSize:'22px'
					},
					message: 'Please Waiting ...'
				});
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading-validasi-pengembalian').hide();
					$('#validasi-pengembalian-list').unblock(); 
					$('#validasi-pengembalian-content').html(data);
				}, 500);
			},
		});
	}

	$(document).ready(function () {
		loadContent();	
		loadContentPengembalian();	

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#cari').on('click', function() {
			loadContent();
			loadContentPengembalian();
		});

		$('body').on('click', '.open-detail', function() {
			var ExId = $(this).attr("id").split(":");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/transaksi/peminjaman_content_detail/'+btoa(ExId[0])+'/'+btoa(ExId[1]),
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

		$('body').on('click', '.proses-validasi', function() {
			var kode_pengajuan = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/approval/validasi_pesanan_proses/'+btoa(kode_pengajuan),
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

		$('body').on('click', '.proses-validasi-pengembalian', function() {
			var kode_pengajuan = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/approval/validasi_pesanan_proses_pengembalian/'+btoa(kode_pengajuan),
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

		$('body').on('click', '.open-st', function() {
			var internal_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/'+btoa(internal_id),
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