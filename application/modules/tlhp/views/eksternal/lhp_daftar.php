<style type="text/css">
.box-border {
	border: 1px solid #cccccc;
	box-shadow: 0 0 10px rgb(0 0 0 / 0%), 0 1px 3px rgb(0 0 0 / 20%);
	margin-bottom: 0;
}
p {
	margin-top: 0;
	margin-bottom: 0;
}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12 my-1">
				<div class="card">
					<div class="row m-0">
						<div class="col-7 text-center" style="background: #00679e;">
							<div class="font-weight-bold py-2 text-white">
								Laporan Hasil Pemeriksaan
							</div>
						</div>
						<div class="col-5" style="padding-left: 0px">
							<div class="row">
								<div class="text-center col-3 py-2" style="background: #00b0f0;">
									<div class="font-weight-bold text-white">
										Sesuai
									</div>
								</div>
								<div class="text-center col-3 py-2" style="background: #00af50;">
									<div class="font-weight-bold  text-white">
										Belum Sesuai
									</div>
								</div>
								<div class="text-center col-3 py-2" style="background: #ffc001;">
									<div class="font-weight-bold  text-white">
										Belum Ditindak-lanjuti
									</div>
								</div>
								<div class="text-center col-3 py-2" style="background: #c10001;">
									<div class="font-weight-bold  text-white">
										Tidak Dapat Ditindak-lanjuti
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>

			<div class="col-12">

				<div class="accordion" id="lhp">
					<?php
					$no_lhp = 1;
					foreach ($result as $row) 
					{
						?>
						<div class="card box-border mb-2 ffRoboto">
							<div class="card-header" id="heading-lhp-<?=$row->id?>" style="padding: 10px;">
								<div class="row m-0">
									<div class="col-7">
										<h2 class="mb-0">
											<button class="btn btn-link collapsed pd0 open-temuan fs14" id="<?=$row->id?>" type="button" data-toggle="collapse" data-target="#collapse-lhp-<?=$row->id?>" aria-expanded="false" aria-controls="collapse-lhp-<?=$row->id?>" style="text-align: left;width: -webkit-fill-available;">
												<b style="color:#00679e;"><?=$no_lhp++?>. &nbsp;&nbsp;&nbsp;<?=$row->nomor?></b>
												<br>
												<p class="m-0 fcgrey">
													<?=strtoupper($row->judul)?>
												</p>
											</button>
										</h2>
									</div>
									<div class="col-5" style="padding-left: 0px">
										<div class="row">
											<div class="text-center col-3 py-2 fs14">
												<div class="font-weight-bold">
													0
												</div>
											</div>
											<div class="text-center col-3 py-2 fs14">
												<div class="font-weight-bold ">
													0
												</div>
											</div>
											<div class="text-center col-3 py-2 fs14">
												<div class="font-weight-bold ">
													0
												</div>
											</div>
											<div class="text-center col-3 py-2 fs14">
												<div class="font-weight-bold ">
													0
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div id="collapse-lhp-<?=$row->id?>" class="collapse" aria-labelledby="heading-lhp-<?=$row->id?>" data-parent="#lhp">
								<div class="card-body">
									<img id="loading-lhp-<?=$row->id?>" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
									<div id="content-temuan-<?=$row->id?>"></div>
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
</section>

<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('body').on('click', '.open-temuan', function() {
			var lhp_id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>tlhp/eksternal/lhp_daftar_temuan/'+btoa(lhp_id),
				dataType: 'html',
				beforeSend: function() {
					$('#loading-lhp-'+lhp_id).show();
				},
				success: function (data) {
					setTimeout(function(){ 
						$('#loading-lhp-'+lhp_id).hide();
						$('#content-temuan-'+lhp_id).html(data);
					}, 500);
				}
			});
		});

		$('body').on('click', '.open-rekomendasi', function() {
			var temuan_id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>tlhp/eksternal/lhp_daftar_rekomendasi/'+btoa(temuan_id),
				dataType: 'html',
				beforeSend: function() {
					$('#loading-temuan-'+temuan_id).show();
				},
				success: function (data) {
					setTimeout(function(){ 
						$('#loading-temuan-'+temuan_id).hide();
						$('#content-rekomendasi-'+temuan_id).html(data);
					}, 500);
				}
			});
		});

		$('body').on('click', '.open-rekomendasi-satker', function() {
			var rekomendasi_id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>tlhp/eksternal/lhp_daftar_rekomendasi_satker/'+btoa(rekomendasi_id),
				dataType: 'html',
				beforeSend: function() {
					$('#loading-rekomendasi-'+rekomendasi_id).show();
				},
				success: function (data) {
					setTimeout(function(){ 
						$('#loading-rekomendasi-'+rekomendasi_id).hide();
						$('#content-rekomendasi-satker-'+rekomendasi_id).html(data);
					}, 500);
				}
			});
		});
	});
</script>