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

	.bg-empty {
		background: #ffdce9;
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
</style>
<?php
function custom_echo($x, $length)
{
	if(strlen($x)<=$length)
	{
		echo $x;
	}
	else
	{
		$y=substr($x,0,$length) . '...';
		echo $y;
	}
}
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> Daftar Telaah Sejawat Internal</h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-lg-12 col-sm-12">
								<table align="center" class="table table-bordered table-striped table-sm">
									<tr style="background: #00112336;">
										<td colspan="8" align="center">
											<strong>TIM PENILAI</strong>
											<br>
											<span><?=$surat_tugas->nomor?></span>
										</td>
									</tr>
									<?php
									if(trim($header->menimbang) != "")
									{
										?>
										<tr style="font-size: 14px;">
											<td align="center" valign="top" width="1%"><i class="ion-ios-copy-outline"></i></td>
											<td valign="top" width="10%">Menimbang</td>
											<td align="center" valign="top" width="2%">:</td>
											<td colspan="4"><?=$header->menimbang?></td>
										</tr>
										<?php
									}
									?>
									<tr style="font-size: 14px;">
										<td valign="center" valign="top" width="1%"><i class="ion-android-people"></i></td>
										<td valign="center" width="3%">Tim</td>
										<td align="center" width="2%" valign="top">:</td>
										<td colspan="4" valign="top">
											<div class="card-body p-0">
												<ul class="users-list clearfix">
													<?php
													foreach ($result_team as $row_team) 
													{
														if ($row_team->foto != '') 
														{
															$foto_team = $row_team->foto;
														}
														else
														{
															$foto_team = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
														}
														?>
														<li>
															<img src="<?=$foto_team?>" class="img-circle-sm" alt="User Image" title="<?=$row_team->gelar_depan.' '.$row_team->auditor_nama.' '.$row_team->gelar_belakang?>" style="width: 32px;height: 32px;">
															<a class="users-list-name" title="<?=$row_team->gelar_depan.' '.$row_team->nama.' '.$row_team->gelar_belakang?>"><?=$row_team->gelar_depan.' '.$row_team->nama.' '.$row_team->gelar_belakang?></a>
															<!-- <span class="users-list-date"><?=$row_team->posisi_name?></span> -->
														</li>
														<?php
													}
													?>
												</ul>
											</div>
										</td>
									</tr>
									<!-- <tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-arrow-graph-up-right"></i></td>
										<td valign="top">Progress</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<?php
											if ($persentase < 30) 
											{
												$bg_progress = 'bg-danger';
											}
											else if ($persentase < 70) 
											{
												$bg_progress = 'bg-warning';
											}
											else if ($persentase >= 70) 
											{
												$bg_progress = 'bg-success';
											}
											else
											{
												$bg_progress = 'bg-primary';
											}
											?>
											<div class="progress mt-1" style="background: #d8d8d8;">
												<div class="progress-bar <?=$bg_progress?> progress-bar-striped active" role="progressbar" aria-valuenow="<?=round($persentase)?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=round($persentase)?>%">
													<b><?=round($persentase)?>%</b>
												</div>
											</div>
										</td>
									</tr> -->
								</table>
								<hr style="border-top: 1px dashed #c1c1c1">
							</div>
							<?php
								$this->load->model('Audit_tsi_lampiran_model');
								$jumlah_pkp = $this->Audit_tsi_lampiran_model->count_by_kategori('PROGRAM KERJA');
								$class_pkp = ($jumlah_pkp > 0) ? 'success' : 'secondary';

								$class_objek = ($total_nomor_st > 0) ? 'success' : 'secondary';

								$jumlah_kt = $this->Audit_tsi_lampiran_model->count_by_kategori('KERTAS KERJA');
								$class_kt = ($jumlah_kt > 0) ? 'success' : 'secondary';

								$jumlah_kuisioner = $this->Audit_tsi_lampiran_model->count_by_kategori('KUISIONER');
								$class_kuisioner = ($jumlah_kuisioner > 0) ? 'success' : 'secondary';

								$jumlah_kl = $this->Audit_tsi_lampiran_model->count_by_kategori('KONSEP LAPORAN');
								$class_kl = ($jumlah_kl > 0) ? 'success' : 'secondary';

								$jumlah_tanggapan = $this->Audit_tsi_lampiran_model->count_by_kategori('TANGGAPAN');
								$class_tanggapan = ($jumlah_tanggapan > 0) ? 'success' : 'secondary';

								$jumlah_ba = $this->Audit_tsi_lampiran_model->count_by_kategori('BERITA ACARA TSI');
								$class_ba = ($jumlah_ba > 0) ? 'success' : 'secondary';

								$jumlah_lf = $this->Audit_tsi_lampiran_model->count_by_kategori('LAPORAN FINAL');
								$class_lf = ($jumlah_lf > 0) ? 'success' : 'secondary';
							?>
							<div class="col-lg-3 col-md-12 col-sm-12">
								<div class="nav flex-column nav-tabs h-100" id="detail-tab" role="tablist" aria-orientation="vertical">
									<a class="nav-link open-list" data-kategori="PROGRAM KERJA" data-jenis="FILE" id="tabs-pkp-tab" data-toggle="pill" href="#tabs-pkp" role="tab" aria-controls="tabs-pkp" ><i class="ion-clipboard mr-2"></i> Program Kerja Penilaian <span class="badge badge-<?=$class_pkp?> right" style="float: right;margin-top: 3px;"><?=$jumlah_pkp?></span></a>
									<a class="nav-link open-list" data-kategori="OBJEK TELAAH" id="tabs-objek-tab" data-toggle="pill" href="#tabs-objek" role="tab" aria-controls="tabs-objek">
									<i class="ion-clipboard mr-2"></i> Objek Telaah 
									<span class="badge badge-<?=$class_objek?> right" style="float: right;margin-top: 3px;">
										<?= $total_nomor_st ?>
									</span>
									</a>
									<a class="nav-link open-list" data-kategori="KERTAS KERJA" data-jenis="FILE" id="tabs-pkp-tab" data-toggle="pill" href="#tabs-pkp" role="tab" aria-controls="tabs-pkp" ><i class="ion-clipboard mr-2"></i> Kertas Kerja Penilaian <span class="badge badge-<?=$class_kt?> right" style="float: right;margin-top: 3px;"><?=$jumlah_kt?></span></a>
									<a class="nav-link open-list" data-kategori="KUISIONER" data-jenis="LINK" id="tabs-pkp-tab" data-toggle="pill" href="#tabs-pkp" role="tab" aria-controls="tabs-pkp" ><i class="ion-clipboard mr-2"></i> Kuisioner <span class="badge badge-<?=$class_kuisioner?> right" style="float: right;margin-top: 3px;"><?=$jumlah_kuisioner?></span></a>
									<a class="nav-link open-list" data-kategori="KONSEP LAPORAN" data-jenis="FILE" id="tabs-pkp-tab" data-toggle="pill" href="#tabs-pkp" role="tab" aria-controls="tabs-pkp" ><i class="ion-clipboard mr-2"></i> Konsep Laporan <span class="badge badge-<?=$class_kl?> right" style="float: right;margin-top: 3px;"><?=$jumlah_kl?></span></a>
									<a class="nav-link open-list" data-kategori="TANGGAPAN" data-jenis="FILE" id="tabs-pkp-tab" data-toggle="pill" href="#tabs-pkp" role="tab" aria-controls="tabs-pkp" ><i class="ion-clipboard mr-2"></i> Tanggapan <span class="badge badge-<?=$class_tanggapan?> right" style="float: right;margin-top: 3px;"><?=$jumlah_tanggapan?></span></a>
									<a class="nav-link open-list" data-kategori="BERITA ACARA TSI" data-jenis="FILE" id="tabs-pkp-tab" data-toggle="pill" href="#tabs-pkp" role="tab" aria-controls="tabs-pkp" ><i class="ion-clipboard mr-2"></i> Berita Acara TSI <span class="badge badge-<?=$class_ba?> right" style="float: right;margin-top: 3px;"><?=$jumlah_ba?></span></a>
									<a class="nav-link open-list" data-kategori="LAPORAN FINAL" data-jenis="FILE" id="tabs-pkp-tab" data-toggle="pill" href="#tabs-pkp" role="tab" aria-controls="tabs-pkp" ><i class="ion-clipboard mr-2"></i> Laporan Final <span class="badge badge-<?=$class_lf?> right" style="float: right;margin-top: 3px;"><?=$jumlah_lf?></span></a>
								</div>
							</div>
							<div class="col-lg-9 col-md-12 col-sm-12" style="border: 1px dashed #c1c1c1;">
								<div class="tab-content" id="detail-tabContent">
									<div id="space-content"></div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-12">
								<br>
								<br>
								<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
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
	var oTable;
	function loadTsiList(kategori, jenis) {
		if (kategori == 'OBJEK TELAAH') {
			var url = "<?php echo site_url('audit/manajemen/telaah_sejawat_internal_list_objek'); ?>";
		} else {
			var url = "<?php echo site_url('audit/manajemen/telaah_sejawat_internal_list'); ?>";
		}

		$.ajax({
			type: "POST",
			url: url,
			data: {kategori: kategori, jenis: jenis},
			success: function(response) {
				$('#space-content').html(response);
			}
		});
	}

	function loadTsiForm(id,kategori,jenis) {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('audit/manajemen/telaah_sejawat_internal_form'); ?>",
			data: {
				id:id,
				kategori:kategori,
				jenis:jenis
			},
			success: function(response) {
				$('#activator').html(response);
			}
		});
	}

	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'top-end',
			showConfirmButton: false,
			timer: 3000
		});

		loadTsiList('PROGRAM KERJA', 'FILE');
		$('.select2').select2();	

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan");
		});

		$('body').on('click', '.open-list', function(e) {
			e.preventDefault();
			var kategori = $(this).data('kategori');
			var jenis = $(this).data('jenis');
			loadTsiList(kategori, jenis);
		});

		$('body').on('click', '.add-lampiran', function(e) {
			e.preventDefault();
			var id = $(this).data('id');
			var kategori = $(this).data('kategori');
			var jenis = $(this).data('jenis');
			loadTsiForm(id,kategori,jenis);
		});

		$('body').on('click', '.delete-lampiran-tsi', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			var kategori = $(this).data('kategori');
			var jenis = $(this).data('jenis');
			var setuju = confirm('Apakah anda yakin untuk menghapus data ini?');
			if (setuju == true) {
				$.ajax({
					type: "POST",
					url: "<?php echo site_url('audit/manajemen/telaah_sejawat_internal_lampiran_delete'); ?>",
					data: {id: id, kategori: kategori, jenis: jenis},
					dataType: 'json',
					success: function(dt) {
						console.log(dt.kategori, dt.jenis);
						
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						if (dt.status == 'success') {
							setTimeout(function() {
								loadTsiList(dt.kategori ?? kategori, dt.jenis ?? jenis);
							}, 200);
						}
					}
				});
			}
		});
	});
</script>