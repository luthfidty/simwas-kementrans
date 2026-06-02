<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>

<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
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
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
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
	.nav-tabs.flex-column .nav-item.show .nav-link, .nav-tabs.flex-column .nav-link.active {
		border-color: #dee2e6 transparent #dee2e6 #dee2e6;
		color: #ffffff;
		font-weight: 800;
		background: #001225;
	}
	.nav-tabs.flex-column .nav-link {
		border-bottom-left-radius: .25rem;
		border-top-right-radius: 0;
		margin-right: -1px;
		color: grey;
	}

	.img-circle-sm {
		border-radius: 50%;
		width: 32px;
		height: 32px;
		margin: 3px;
	}
	.users-list>li {
		float: left;
		padding: 10px;
		text-align: center;
		width: 10%;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}
	.cpointer {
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
	.btn-tool:hover {
		color: white;
	}
	.tvalign {
		vertical-align: middle !important;
	}
	tr[aria-expanded="true"]{
		background-color: aliceblue;
		font-weight: 800;
	}
	.noshadow {
		box-shadow: none;
	}
	.border-dash {
		border: 1px dashed #b1b1b1;
	}
	.border-none {
		border: none !important;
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
		margin: 0 0 2em;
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

	.btn-xs {
		margin: 2px 0;
	}

	.modal-fullscreen {
		width: 100vw;
		height: 100%;
		max-width: none;
		margin: 0;
	}

	.select2-selection--single {
		height: 100% !important;
	}

	.select2-selection__rendered{
		word-wrap: break-word !important;
		text-overflow: inherit !important;
		white-space: normal !important;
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
		margin-left: 40px;
	}

	.item-attachment-label {
		padding: 0;
		line-height: 40px;
		width: 40px;
		height: 40px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9, 30, 66, .04);
		margin-right: 0px;
		font-family: sans-serif;
	}
	/* memastikan animasi pulse tersedia */
	@keyframes pulse{0%{opacity:.3}50%{opacity:1}100%{opacity:.3}}
</style>
<section class="content ffRoboto fs14">
	<div class="container-fluid">
		<div class="row dnone" id="second-section">
		</div>
		<div class="row" id="main-section">
			<?php
			if ($this->auth->role_id() != 19) {
				?>
				<div class="col-sm-12 mb-2">
					<button type="button" id="back" class="btn btn-default btn-sm btn-block bg-white"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
				</div>
				<?php
			}
			?>
			<div class="col-lg-4 col-md-12 col-sm-12">
				<div class="row">
					<div class="col-sm-12">
						<div class="card">
							<div class="card-header py-2" style="background: #e7e7e7;">
								<h3 class="card-title fw800 fs14">Profil Laporan Hasil Pemeriksaan <img id="loading-profil" class="dnone" src="<?php echo base_url(); ?>loading.gif"></h3>
							</div>
							<div class="card-body p-0">
								<div id="space-profil">
									<!-- Ajax Content Profil -->
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-12">
						<div class="card">
							<div class="card-header py-2" style="background: #e7e7e7;">
								<h3 class="card-title fw800 fs14">Dasar, Tujuan & Lingkup Pemeriksaan <img id="loading-pemeriksaan" class="dnone" src="<?php echo base_url(); ?>loading.gif"></h3>
							</div>
							<div class="card-body p-0">
								<div id="space-pemeriksaan">
									<!-- Ajax Content Pemeriksaan -->
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-8 col-md-12 col-sm-12">
				<?php if ($jawaban60hari && !empty($header->tanggal_expired)): ?>
					<div class="col-lg-12 col-md-12 col-sm-12 mb-2">
						<div class="cd-wrap w-100 justify-content-center ffSystemUi" data-expired="<?= date('c', strtotime($header->tanggal_expired)) ?>" style="display:inline-flex; align-items:center; gap:6px; background:#fff7ed; border:1px solid #fdba74; color:#9a3412; padding:4px 8px; border-radius:8px; font-weight: 600; font-size: 18px;">
							<span class="dot" style="width:10px;height:10px;border-radius:50%;background:#f97316;display:inline-block;animation:pulse 1.2s infinite"></span>
							<span>Memenuhi jawaban 60 hari: <span class="cd-text">-</span></span>
						</div>
					</div>
				<?php endif; ?>
				<div class="col-lg-12 col-md-12 col-sm-12" id="space-content">
					<!-- Content LHP -->
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();

		loadLhpProfil();
		loadLhpPemeriksaan();
		<?php
		if ($content_tl)
		{
			?>
			loadTindaklanjut('<?=$internal_tlhp_rekomendasi_id?>');
			<?php
		}
		else
		{
			?>
			loadLhpList('ALL');
			<?php
		}
		?>

		// Profil
		$('body').on('click', '.open-st', function() {
			var internal_id = $(this).attr("id");
			loadSuratTugas(internal_id);
		});

		// Satker
		$('body').on('click', '.add-satker', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_satker_id = '';
			manage_satker(internal_tlhp_id, internal_tlhp_satker_id);
		});

		$('body').on('click', '.manage-satker', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_satker_id = '';
			manage_satker(internal_tlhp_id, internal_tlhp_satker_id);
		});

		$('body').on('click', '.edit-satker', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_satker_id = $(this).attr("id");
			manage_satker(internal_tlhp_id, internal_tlhp_satker_id);
		});

		$('body').on('click', '.delete-satker', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_satker_id = $(this).attr("id");
			delete_satker(internal_tlhp_id, internal_tlhp_satker_id);
		});

		// Temuan
		$('body').on('click', '.add-temuan', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_temuan_id = '';
			manage_temuan(internal_tlhp_id, internal_tlhp_temuan_id);
		});

		$('body').on('click', '.edit-temuan', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_temuan_id = $(this).attr("id");
			manage_temuan(internal_tlhp_id, internal_tlhp_temuan_id);
		});

		$('body').on('click', '.delete-temuan', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_temuan_id = $(this).attr("id");
			delete_temuan(internal_tlhp_id, internal_tlhp_temuan_id);
		});

		$('body').on('click', '.refresh-temuan', function() {
			loadTemuan();
		});

		$('body').on('click', '.default-temuan', function() {
			loadTemuan();
		});

		// Rekomendasi
		$('body').on('click', '.detail-rekomendasi', function() {
			var internal_tlhp_temuan_id = $(this).attr("id");
			loadRekomendasi(internal_tlhp_temuan_id);
			$('html, body').animate({
				scrollTop: $("#space-rekomendasi").offset().top
			}, 500);
		});

		$('body').on('click', '.add-rekomendasi', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_rekomendasi_id = '';
			manage_rekomendasi(internal_tlhp_id, internal_tlhp_rekomendasi_id);
		});

		$('body').on('click', '.edit-rekomendasi', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_rekomendasi_id = $(this).attr("id");
			manage_rekomendasi(internal_tlhp_id, internal_tlhp_rekomendasi_id);
		});

		$('body').on('click', '.delete-rekomendasi', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_rekomendasi_id = $(this).attr("id");
			delete_rekomendasi(internal_tlhp_id, internal_tlhp_rekomendasi_id);
		});

		$('body').on('click', '.bypass-rekomendasi', function() {
			var internal_tlhp_rekomendasi_id = $(this).attr("id");
			bypass_rekomendasi(internal_tlhp_rekomendasi_id);
		});

		$('body').on('click', '.refresh-rekomendasi', function() {
			loadRekomendasi('ALL');
		});

		$('body').on('click', '.default-rekomendasi', function() {
			loadRekomendasi('ALL');
		});

		// Rekam Jejak
		$('body').on('click', '.mapping-rekam-jejak', function() {
			var internal_tlhp_id 			 = $(this).attr("id").split(":")[0];
			var internal_tlhp_temuan_id 	 = $(this).attr("id").split(":")[1];
			var internal_tlhp_rekomendasi_id = $(this).attr("id").split(":")[2];
			mapping_rekam_jejak(internal_tlhp_id, internal_tlhp_temuan_id, internal_tlhp_rekomendasi_id);
		});

		$('body').on('click', '.close-rekam-jejak', function() {
			var rekomendasiID = $(this).attr('id');
			loadTablePlaceholder('second-section');
			$('html, body').animate({scrollTop:0},500);
			setTimeout(function(){
				$('#main-section').show();
				$('#second-section').hide();
				$('html, body').animate({
					scrollTop: $("#tr-rekomendasi-"+rekomendasiID).offset().top + (-350)
				}, 1000);
			}, 1000);
		});

		// Tindak lanjut
		$('body').on('click', '.detail-tindaklanjut', function() {
			var internal_tlhp_rekomendasi_id = $(this).attr("id");
			loadTindaklanjut(internal_tlhp_rekomendasi_id);
			$('#form_modal').modal('hide');
		});

		$('body').on('click', '.add-tindaklanjut', function() {
			var internal_tlhp_rekomendasi_id = $(this).attr("id");
			manage_tindaklanjut(internal_tlhp_rekomendasi_id, '');
		});

		$('body').on('click', '.edit-tindaklanjut', function() {
			var internal_tlhp_rekomendasi_id = $(this).attr("id").split(":")[0];
			var internal_tlhp_tindaklanjut_id = $(this).attr("id").split(":")[1];
			manage_tindaklanjut(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id);
		});

		$('body').on('click', '.delete-tindaklanjut', function() {
			var internal_tlhp_rekomendasi_id = $(this).attr("id").split(":")[0];
			var internal_tlhp_tindaklanjut_id = $(this).attr("id").split(":")[1];
			delete_tindaklanjut(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id);
		});

		$('body').on('click', '.refresh-tindaklanjut', function() {
			var internal_tlhp_rekomendasi_id = $(this).attr("id");
			loadTindaklanjut(internal_tlhp_rekomendasi_id);
		});

		$('body').on('click', '.closing-tindaklanjut', function() {
			var internal_tlhp_rekomendasi_id  = $(this).attr("id").split(":")[0];
			var internal_tlhp_tindaklanjut_id = $(this).attr("id").split(":")[1];
			closing_tindaklanjut(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id);
		});

		$('body').on('click', '.bypass-tindaklanjut', function() {
			var internal_tlhp_rekomendasi_id  = $(this).attr("id").split(":")[0];
			var internal_tlhp_tindaklanjut_id = $(this).attr("id").split(":")[1];
			bypass_tindaklanjut(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id);
		});

		$('body').on('click', '.buat-ba', function() {
			var internal_tlhp_satker_id  					 = $(this).attr("id").split(":")[0];
			var internal_tlhp_tindaklanjut_tanggal = $(this).attr("id").split(":")[1];
			var url 															 = "<?php echo site_url();?>tlhp/internal/lhp_ba_add/?satker_id="+btoa(internal_tlhp_satker_id)+'&tanggal='+btoa(internal_tlhp_tindaklanjut_tanggal)
			window.open(url, "_blank");
		});

		$('body').on('click', '.list-rekomendasi', function() {
			var internal_tlhp_id = '<?=$id?>';
			loadTindaklanjutRekomendasi(internal_tlhp_id);
		});

		$('body').on('click', '.lhp-detail', function() {
			var internal_tlhp_temuan_id = $(this).attr("id");
			loadLhpList(internal_tlhp_temuan_id);
			setTimeout(function(){
				$('html, body').animate({
					scrollTop: $("#space-rekomendasi").offset().top
				}, 500);
			}, 500);
		});

		// Lampiran
		$('body').on('click', '.add-lampiran', function() {
			var internal_tlhp_tindaklanjut_id = $(this).attr("id").split("-")[2];
			$('#button-lampiran-'+internal_tlhp_tindaklanjut_id).hide();
			$('#space-lampiran-'+internal_tlhp_tindaklanjut_id).slideDown();
		});

		$('body').on('click', '.delete-lampiran-tl', function() {
			var internal_tlhp_rekomendasi_id = $(this).attr("id").split(":")[0];
			var internal_tlhp_lampiran_id = $(this).attr("id").split(":")[1];
			delete_tindaklanjut_lampiran(internal_tlhp_rekomendasi_id, internal_tlhp_lampiran_id);
		});

		$('body').on('click', '.delete-lampiran-apip', function() {
			var internal_tlhp_rekomendasi_id = $(this).attr("id").split(":")[0];
			var internal_tlhp_tindaklanjut_id = $(this).attr("id").split(":")[1];
			var internal_tlhp_lampiran_id = $(this).attr("id").split(":")[2];
			delete_tindaklanjut_lampiran_apip(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id, internal_tlhp_lampiran_id);
		});

		// Berita Acara
		$('body').on('click', '.open-detail-ba', function() {
			var internal_tlhp_ba_id = $(this).attr("id");
			window.open("<?php echo site_url();?>api/tlhp/internal_lhp_ba_pdf/"+btoa(internal_tlhp_ba_id), "_blank");
		});

		$('body').on('click', '.open-lampiran-ba', function() {
			var file_pendukung = $(this).attr("id");
			window.open("<?=base_url().'uploads/lampiran/tlhp/internal/'?>"+file_pendukung, "_blank");
		});

		$('body').on('click', '.manage-lampiran-verifikator', function() {
			var internal_tlhp_id = '<?=$id?>';
			var internal_tlhp_rekomendasi_id = $(this).attr('id').split(':')[0];
			var internal_tlhp_tindaklanjut_id = $(this).attr('id').split(':')[1];
			var internal_tlhp_lampiran_id = $(this).attr('id').split(':')[2];
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/verifikator_tindaklanjut_lampiran/<?= base64_encode($internal_tlhp_rekomendasi_id) ?>/' + btoa(internal_tlhp_tindaklanjut_id) + '/' + btoa(internal_tlhp_lampiran_id),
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
		});
		
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/internal/lhp");
		});

		function manage_satker(internal_tlhp_id, internal_tlhp_satker_id)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_satker/'+btoa(internal_tlhp_id)+'/'+btoa(internal_tlhp_satker_id),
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
		}

		function manage_temuan(internal_tlhp_id, internal_tlhp_temuan_id)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_temuan/'+btoa(internal_tlhp_id)+'/'+btoa(internal_tlhp_temuan_id),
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
		}

		function manage_rekomendasi(internal_tlhp_id, internal_tlhp_rekomendasi_id)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_rekomendasi/'+btoa(internal_tlhp_id)+'/'+btoa(internal_tlhp_rekomendasi_id),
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
		}

		function mapping_rekam_jejak(internal_tlhp_id, internal_tlhp_temuan_id, internal_tlhp_rekomendasi_id) {
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_rekomendasi_rekam_jejak/'+btoa(internal_tlhp_id)+'/'+btoa(internal_tlhp_temuan_id)+'/'+btoa(internal_tlhp_rekomendasi_id),
				dataType: 'html',
				beforeSend: function() {
					loadTablePlaceholder('second-section');
				},
				success: function (result) {
					$('html, body').animate({scrollTop:0},500);
					$('#main-section').hide();
					$('#second-section').show();
					setTimeout(function(){
						$('#second-section').html(result);
					}, 1000);
				}
			});
		}

		function manage_tindaklanjut(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_tindaklanjut/'+btoa(internal_tlhp_rekomendasi_id)+'/'+btoa(internal_tlhp_tindaklanjut_id),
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
		}

		function closing_tindaklanjut(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id)
		{
			var setuju = confirm('Apakah anda yakin data tindak lanjut ini akan ditutup?');
			if(setuju==true)
			{
				$.ajax({
					url: '<?php echo site_url(); ?>tlhp/internal/closing_lhp_tindaklanjut/'+btoa(internal_tlhp_rekomendasi_id)+'/'+btoa(internal_tlhp_tindaklanjut_id),
					dataType: 'json',
					success: function (dt) {
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						if(loadTindaklanjut(internal_tlhp_rekomendasi_id)) {
							setTimeout(function(){
								$("#tr-tl-"+internal_tlhp_tindaklanjut_id).attr("aria-expanded","true");
								$("#tr-tl-target-"+internal_tlhp_tindaklanjut_id).addClass("collapse show");
								$('html, body').animate({
									scrollTop: $("#datatable-tindaklanjut").offset().top
								}, 500);
							}, 1500);
						}
					}
				});
			}
		}

		function bypass_tindaklanjut(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_tindaklanjut_bypass/'+btoa(internal_tlhp_rekomendasi_id)+'/'+btoa(internal_tlhp_tindaklanjut_id),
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
		}

		function bypass_rekomendasi(internal_tlhp_rekomendasi_id)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_rekomendasi_bypass/'+btoa(internal_tlhp_rekomendasi_id),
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
		}

		function delete_satker(internal_tlhp_id, internal_tlhp_satker_id)
		{
			var setuju = confirm('Apakah anda yakin data satker ini akan dihapus?');
			if(setuju==true)
			{
				$.ajax({
					url: '<?php echo site_url(); ?>tlhp/internal/delete_lhp_satker/'+btoa(internal_tlhp_id)+'/'+btoa(internal_tlhp_satker_id),
					dataType: 'json',
					success: function (dt) {
						if (dt.status == 'success')
						{
							loadSatker();
						}
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
					}
				});
			}
		}

		function delete_temuan(internal_tlhp_id, internal_tlhp_temuan_id)
		{
			var setuju = confirm('Apakah anda yakin data temuan ini akan dihapus?');
			if(setuju==true)
			{
				$.ajax({
					url: '<?php echo site_url(); ?>tlhp/internal/delete_lhp_temuan/'+btoa(internal_tlhp_id)+'/'+btoa(internal_tlhp_temuan_id),
					dataType: 'json',
					success: function (dt) {
						if (dt.status == 'success')
						{
							loadTemuan();
						}
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
					}
				});
			}
		}

		function delete_rekomendasi(internal_tlhp_id, internal_tlhp_rekomendasi_id)
		{
			var setuju = confirm('Apakah anda yakin data rekomendasi ini akan dihapus?');
			if(setuju==true)
			{
				$.ajax({
					url: '<?php echo site_url(); ?>tlhp/internal/delete_lhp_rekomendasi/'+btoa(internal_tlhp_id)+'/'+btoa(internal_tlhp_rekomendasi_id),
					dataType: 'json',
					success: function (dt) {
						if (dt.status == 'success')
						{
							loadRekomendasi('ALL');
						}
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
					}
				});
			}
		}

		function delete_tindaklanjut(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id)
		{
			var setuju = confirm('Apakah anda yakin data tindak lanjut ini akan dihapus?');
			if(setuju==true)
			{
				$.ajax({
					url: '<?php echo site_url(); ?>tlhp/internal/delete_lhp_tindaklanjut/'+btoa(internal_tlhp_tindaklanjut_id),
					dataType: 'json',
					success: function (dt) {
						if (dt.status == 'success')
						{
							loadTindaklanjutList(internal_tlhp_rekomendasi_id);
						}
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
					}
				});
			}
		}

		function delete_tindaklanjut_lampiran(internal_tlhp_rekomendasi_id, internal_tlhp_lampiran_id)
		{
			var setuju = confirm('Apakah anda yakin data lampiran ini akan dihapus?');
			if(setuju==true)
			{
				$.ajax({
					url: '<?php echo site_url(); ?>tlhp/internal/delete_lhp_tindaklanjut_lampiran/'+btoa(internal_tlhp_lampiran_id),
					dataType: 'json',
					success: function (dt) {
						if (dt.status == 'success')
						{
							if(loadTindaklanjutList(internal_tlhp_rekomendasi_id)) {
								if (dt.id != null)
								{
									setTimeout(function(){
										$("#tr-tl-"+dt.id).attr("aria-expanded","true");
										$("#tr-tl-target-"+dt.id).addClass("collapse show");
										$('html, body').animate({
											scrollTop: $("#datatable-tindaklanjut").offset().top
										}, 500);
									}, 1500);
								}
							}
						}
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
					}
				});
			}
		}

		function delete_tindaklanjut_lampiran_apip(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id, internal_tlhp_lampiran_id)
		{
			var setuju = confirm('Apakah anda yakin data lampiran ini akan dihapus?');
			if(setuju==true)
			{
				$.ajax({
					url: '<?php echo site_url(); ?>tlhp/internal/delete_lhp_tindaklanjut_lampiran/'+btoa(internal_tlhp_lampiran_id),
					dataType: 'json',
					success: function (dt) {
						if (dt.status == 'success')
						{
							if(loadTindaklanjutList(internal_tlhp_rekomendasi_id)) {
								if (internal_tlhp_tindaklanjut_id != null)
								{
									setTimeout(function(){
										$("#tr-tl-"+internal_tlhp_tindaklanjut_id).attr("aria-expanded","true");
										$("#tr-tl-target-"+internal_tlhp_tindaklanjut_id).addClass("collapse show");
										$('html, body').animate({
											scrollTop: $("#datatable-tindaklanjut").offset().top
										}, 500);
									}, 1500);
								}
							}
						}
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
					}
				});
			}
		}
	});

	function loadSuratTugas(internal_id)
	{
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
	}

	function loadLhpList(internal_tlhp_temuan_id)
	{
		$.ajax({
			url: '<?php echo site_url();?>tlhp/internal/lhp_detail_list/<?=base64_encode($id)?>/<?=base64_encode("ALL")?>',
			dataType: 'html',
			success: function (result) {
				$('html, body').animate({scrollTop:0},500);
				$('#space-content').html(result);
				setTimeout(function(){
					loadSatker();
					loadTemuan();
					loadRekomendasi(internal_tlhp_temuan_id);
				}, 100);
			}
		});
	}

	function loadLhpProfil()
	{
		$.ajax({
			url: '<?php echo site_url();?>tlhp/internal/lhp_detail_profil/<?=base64_encode($id)?>',
			dataType: 'html',
			beforeSend: function() {
				$("#loading-profil").show();
				loadTablePlaceholder('space-profil');
			},
			success: function (result) {
				setTimeout(function(){
					$('#space-profil').html(result);
					$("#loading-profil").hide();
				}, 1000);
			}
		});
	}

	function loadLhpPemeriksaan()
	{
		$.ajax({
			url: '<?php echo site_url();?>tlhp/internal/lhp_detail_pemeriksaan/<?=base64_encode($id)?>',
			dataType: 'html',
			beforeSend: function() {
				$("#loading-pemeriksaan").show();
				loadTablePlaceholder('space-pemeriksaan');
			},
			success: function (result) {
				setTimeout(function(){
					$('#space-pemeriksaan').html(result);
					$("#loading-pemeriksaan").hide();
				}, 1500);
			}
		});
	}

	function loadSatker()
	{
		$.ajax({
			url: '<?php echo site_url();?>tlhp/internal/lhp_detail_satker/<?=base64_encode($id)?>',
			dataType: 'html',
			beforeSend: function() {
				$("#loading-satker").show();
				loadHeaderPlaceholder('space-satker');
			},
			success: function (result) {
				setTimeout(function(){
					$('#space-satker').html(result);
					$("#loading-satker").hide();
				}, 1000);
			}
		});
	}

	function loadTemuan()
	{
		$.ajax({
			url: '<?php echo site_url();?>tlhp/internal/lhp_detail_temuan/<?=base64_encode($id)?>',
			dataType: 'html',
			beforeSend: function() {
				$("#loading-temuan").show();
				loadTablePlaceholder('space-temuan');
			},
			success: function (result) {
				setTimeout(function(){
					$('#space-temuan').html(result);
					$("#loading-temuan").hide();
				}, 1500);
			}
		});
	}

	function loadRekomendasi(internal_tlhp_temuan_id)
	{
		$.ajax({
			url: '<?php echo site_url();?>tlhp/internal/lhp_detail_rekomendasi/<?=base64_encode($id)?>/'+btoa(internal_tlhp_temuan_id),
			dataType: 'html',
			beforeSend: function() {
				$("#loading-rekomendasi").show();
				loadTablePlaceholder('space-rekomendasi');
			},
			success: function (result) {
				setTimeout(function(){
					$('#space-rekomendasi').html(result);
					$("#loading-rekomendasi").hide();
				}, 1500);
			}
		});
	}

	function loadTindaklanjut(internal_tlhp_rekomendasi_id)
	{
		$.ajax({
			url: '<?php echo site_url();?>tlhp/internal/lhp_detail_tindaklanjut/'+btoa(internal_tlhp_rekomendasi_id),
			dataType: 'html',
			beforeSend: function() {
				loadHeaderPlaceholder('space-content');
			},
			success: function (result) {
				$('#space-content').html(result);
				if(loadTindaklanjutList(internal_tlhp_rekomendasi_id))
				{
					$('html, body').animate({scrollTop:0}, 'slow');
				}
			},
		});
	}

	function loadTindaklanjutList(internal_tlhp_rekomendasi_id)
	{
		$.ajax({
			url: '<?php echo site_url();?>tlhp/internal/lhp_detail_tindaklanjut_list/'+btoa(internal_tlhp_rekomendasi_id),
			dataType: 'html',
			beforeSend: function() {
				$("#loading-tindaklanjut").show();
				loadTablePlaceholder('space-tindaklanjut');
			},
			success: function (result) {
				setTimeout(function(){
					$('#space-tindaklanjut').html(result);
					$("#loading-tindaklanjut").hide();
				}, 1000);
			}
		});

		return true;
	}

	function loadTindaklanjutRekomendasi(internal_tlhp_id)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/internal/lhp_detail_rekomendasi_list/'+btoa(internal_tlhp_id),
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
	}

	function loadHeaderPlaceholder(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12">';
		loading += '<div class="ph-item border-none m-0 px-0" style="padding: 10px">';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

		$("#"+id_content+"").html(loading);
	}

	function loadTablePlaceholder(id_content)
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
		loading += '</div>';
		loading += '</div>';

		$("#"+id_content+"").html(loading);
	}
</script>
<script type="text/javascript">
(function(){
	var el = document.querySelector('.cd-wrap'); if(!el) return;
	function pad(n){ return (n<10?'0':'')+n; }
	function endOfDay(ts){ var d = new Date(ts); d.setHours(23,59,59,999); return d.getTime(); }
	function tick(){
		var expAttr = el.getAttribute('data-expired');
		var baseTs = expAttr ? new Date(expAttr).getTime() : NaN;
		if(isNaN(baseTs)) return;
		var target = endOfDay(baseTs);
		var now = Date.now();
		var txt = el.querySelector('.cd-text'); if(!txt) return;
		var diff = Math.floor((target - now)/1000);
		if (diff <= 0){
			el.style.background = '#fee2e2';
			el.style.borderColor = '#fca5a5';
			el.style.color = '#991b1b';
			txt.textContent = 'Sudah melebihi 60 Hari';
			return;
		}
		var days = Math.floor(diff/86400);
		var hours = Math.floor((diff % 86400) / 3600);
		var minutes = Math.floor((diff % 3600) / 60);
		var seconds = diff % 60;
		var parts = [];
		if (days > 0) parts.push(days + ' hari');
		if (hours > 0 || days > 0) parts.push(pad(hours) + ' jam');
		if (minutes > 0 || hours > 0 || days > 0) parts.push(pad(minutes) + ' menit');
		parts.push(pad(seconds) + ' detik lagi');
		txt.textContent = parts.join(', ');
		setTimeout(tick, 1000);
	}
	tick();
})();
</script>
