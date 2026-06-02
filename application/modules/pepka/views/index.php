<style>
	.hover-item:hover {
		background:#d8d8d8 !important;
		border-radius:5%;
	}
	.breadcrumbs {
		display:none;
	}
	.dnone {
		display:none;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-12">
				<div class="card shadow-none">
					<div class="card-body ffSystemUi fs14">
						<center>
							<br>
							<br>
							<div class="row w-75">
								<div class="col-lg-4 text-center cpointer" title="Perencanaan">
									<img class="open-perencanaan" src="<?php echo base_url(); ?>uploads/icon/renval-perencanaan.png" alt="User Image" style="width:100%;">
									<br>
									<button type="button" class="btn btn-sm btn-dark py-1 px-3 open-perencanaan" style="width:90%;background: #344955;color: #a25b0a;border-color: #344955;"><h2 class="mb-0 fw800 text-white">Perencanaan</h2></button>
									<div class="dnone menu-perencanaan">
										<?php 
										if ($permission_perencanaan) {
											foreach ($permission_perencanaan as $perencanaan) {
												$namelow    = strtolower($perencanaan->name);
												$exName     = explode('.', $namelow);
												$exCaption  = explode('.', $perencanaan->description);
												$strCaption = $exCaption[1];
												?>
												<a href="<?=site_url().str_replace('.', '/', $namelow)?>" class="btn btn-sm btn-default py-2 px-3 mt-3 text-left hover-item" style="width:90%;background:#f1f1f1;border-color: #f1f1f1;" target="_blank"><h6 class="mb-0"><i class="fa fa-angle-double-right nav-icon mr-2"></i><?=$exCaption[0]?> <?=$strCaption?></h6></a>
											<?php 
											}
										} else {
											?>
											<a href="#" class="btn btn-sm btn-default py-2 px-3 mt-3 text-danger" style="width:90%;background:#ffeded;border-color: red;"><h6 class="mb-0"><i class="fa fa-warning nav-icon mr-2 text-danger"></i>Belum ada akses</h6></a>
											<?php
										}
										?>
									</div>
								</div>
								<div class="col-lg-4 text-center cpointer" title="Monev">
									<img class="open-monev" src="<?php echo base_url(); ?>uploads/icon/renval-monev.png" alt="User Image" style="width:100%;">
									<br>
									<button type="button" class="btn btn-sm btn-dark py-1 px-3 open-monev" style="width:90%;background: #344955;color: #a25b0a;border-color: #344955;"><h2 class="mb-0 fw800 text-white">Monev</h2></button>
									<div class="dnone menu-monev">
										<?php 
										if ($permission_monev) {
											foreach ($permission_monev as $monev) {
												$namelow    = strtolower($monev->name);
												$exName     = explode('.', $namelow);
												$exCaption  = explode('.', $monev->description);
												$strCaption = $exCaption[1];
												?>
												<a href="<?=site_url().str_replace('.', '/', $namelow)?>" class="btn btn-sm btn-default py-2 px-3 mt-3 text-left hover-item" style="width:90%;background:#f1f1f1;border-color: #f1f1f1;" target="_blank"><h6 class="mb-0"><i class="fa fa-angle-double-right nav-icon mr-2"></i><?=$exCaption[0]?> <?=$strCaption?></h6></a>
											<?php 
											}
										} else {
											?>
											<a href="#" class="btn btn-sm btn-default py-2 px-3 mt-3 text-danger" style="width:90%;background:#ffeded;border-color: red;"><h6 class="mb-0"><i class="fa fa-warning nav-icon mr-2 text-danger"></i>Belum ada akses</h6></a>
											<?php
										}
										?>
									</div>
								</div>
								<div class="col-lg-4 text-center cpointer" title="Pelaporan">
									<img class="open-pelaporan" src="<?php echo base_url(); ?>uploads/icon/renval-pelaporan.png" alt="User Image" style="width:100%;">
									<br>
									<button type="button" class="btn btn-sm btn-dark py-1 px-3 open-pelaporan" style="width:90%;background: #344955;color: #a25b0a;border-color: #344955;"><h2 class="mb-0 fw800 text-white">Pelaporan</h2></button>
									<div class="dnone menu-pelaporan">
										<?php 
										if ($permission_pelaporan) {
											foreach ($permission_pelaporan as $pelaporan) {
												$namelow    = strtolower($pelaporan->name);
												$exName     = explode('.', $namelow);
												$exCaption  = explode('.', $pelaporan->description);
												$strCaption = $exCaption[1];
												?>
												<a href="<?=site_url().str_replace('.', '/', $namelow)?>" class="btn btn-sm btn-default py-2 px-3 mt-3 text-left hover-item" style="width:90%;background:#f1f1f1;border-color: #f1f1f1;" target="_blank"><h6 class="mb-0"><i class="fa fa-angle-double-right nav-icon mr-2"></i><?=$exCaption[0]?> <?=$strCaption?></h6></a>
											<?php 
											}
										} else {
											?>
											<a href="#" class="btn btn-sm btn-default py-2 px-3 mt-3 text-danger" style="width:90%;background:#ffeded;border-color: red;"><h6 class="mb-0"><i class="fa fa-warning nav-icon mr-2 text-danger"></i>Belum ada akses</h6></a>
											<?php
										}
										?>
									</div>
								</div>
							</div>
						</center>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.open-perencanaan').on('click', function() {
			$('.menu-perencanaan').slideToggle();
			$('.menu-monev').hide();
			$('.menu-pelaporan').hide();
		});

		$('.open-monev').on('click', function() {
			$('.menu-monev').slideToggle();
			$('.menu-perencanaan').hide();
			$('.menu-pelaporan').hide();
		});

		$('.open-pelaporan').on('click', function() {
			$('.menu-pelaporan').slideToggle();
			$('.menu-perencanaan').hide();
			$('.menu-monev').hide();
		});
	});
</script>