<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/fontawesome-free/css/all.min.css">
<!-- Ionicons -->
<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
<!-- Tempusdominus Bbootstrap 4 -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
<!-- iCheck -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
<!-- SweetAlert2 -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
<!-- summernote -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/summernote/summernote-bs4.css">
<!-- Toastr -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/toastr/toastr.min.css">
<!-- Theme style -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/dist/css/adminlte.min.css">
<!-- overlayScrollbars -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
<!-- Daterange picker -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/daterangepicker/daterangepicker.css">
<!-- summernote -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/summernote/summernote-bs4.css">
<!-- Select2 -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<!-- DataTables -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
<!-- Google Font: Source Sans Pro -->
<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.1.2/css/fixedHeader.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.2.2/css/buttons.bootstrap.min.css">
<style type="text/css">
	#sidebar-overlay {
		z-index: 100;
	}
	.navbar-light .navbar-nav .active>.nav-link, .navbar-light .navbar-nav .nav-link.active, .navbar-light .navbar-nav .nav-link.show, .navbar-light .navbar-nav .show>.nav-link {
		color: rgb(23 162 184);
		font-weight: 800;
	}
	#popup{
		display: none;
		border: 1px solid black;
	}

	.cell-which-triggers-popup{
		cursor: pointer;    
	}

	.cell-which-triggers-popup:hover{
		background-color: yellow;    
	}
	#floatmenu {
		border-radius: 5px 0px 0px 5px;
		position: fixed;
		display: inline-block;
		z-index: 1000;
		padding: 5px;
		top: 40%;
		right: 0;
	}
	#floatmenu .btn {
		margin-bottom: 5px;
	}
	.label-inverse, .badge-inverse {
		background-color: #001123;
	}
	.btn-success {
		background-color: #5bb75b;
		*background-color: #51a351;
		background-image: -ms-linear-gradient(top,#62c462,#51a351);
		background-image: -webkit-gradient(linear,0 0,0 100%,from(#62c462),to(#51a351));
		background-image: -webkit-linear-gradient(top,#62c462,#51a351);
		background-image: -o-linear-gradient(top,#62c462,#51a351);
		background-image: -moz-linear-gradient(top,#62c462,#51a351);
		background-image: linear-gradient(top,#62c462,#51a351);
		background-repeat: repeat-x;
		border-color: #51a351 #51a351 #387038;
		border-color: rgba(0,0,0,0.1) rgba(0,0,0,0.1) rgba(0,0,0,0.25);
		filter: progid:dximagetransform.microsoft.gradient(startColorstr='#62c462',endColorstr='#51a351',GradientType=0);
		filter: progid:dximagetransform.microsoft.gradient(enabled=false);
	}
	.icon-plus {
		background-position: -408px -96px;
	}
	.table>tbody>tr.active>td, .table>tbody>tr.active>th, .table>tbody>tr>td.active, .table>tbody>tr>th.active, .table>tfoot>tr.active>td, .table>tfoot>tr.active>th, .table>tfoot>tr>td.active, .table>tfoot>tr>th.active, .table>thead>tr.active>td, .table>thead>tr.active>th, .table>thead>tr>td.active, .table>thead>tr>th.active {
		background-color: #337ab7;
		color: white;
	}
	.navbar-light .navbar-nav .nav-link {
		color: rgb(255 255 255);font-weight: 800;
	}
	.navbar-light .navbar-nav .nav-link.active:hover {
		color: red;
	}
	.navbar-dark .navbar-nav .active>.nav-link, .navbar-dark .navbar-nav .nav-link.active, .navbar-dark .navbar-nav .nav-link.show, .navbar-dark .navbar-nav .show>.nav-link {
		color: #ffc107;
		font-weight: 800;
	}

	.dropdown-menu.show {
		display: block;
		padding: 0px;
		width: 280px;
		left: inherit;
		right: 0;
	}

	.tb-header-bg {
		font-weight: 800;
		background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);
	}
	table.fixedHeader-floating.no-footer {
		top: 60px !important;
	}

	table.fixedHeader-floating {
		top: 60px !important;
	}

	@media only screen and (max-width: 1200px) {
		.header_menu_caption {
			display: none;
		}
	}
</style>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery/jquery-3.5.0.min.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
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

	.timeline {
		width: 100%;
		max-width: 800px;
		background: #fff;
		padding: 25px 50px;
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
		padding-right: 30px;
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
		right: -8px;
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
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<table align="center" width="100%">
					<tr>
						<td align="center">
							<img src="<?php echo base_url(); ?>uploads/kop_surat/INSPEKTORAT-JENDERAL.jpg" style="width: 100%;">
						</td>
					</tr>
				</table>
				<table align="center" width="100%">
					<tr>
						<td colspan="7" align="center"><strong style="font-size: 18pt;">PENETAPAN STATUS TINDAK LANJUT ATAS HASIL PEMERIKSAAN APIP</strong></td>
					</tr>
				</table>
			</div>
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="ion-clipboard"></i> Detail LHP</h3>
					</div>
					<div class="card-body" style="padding: 10px 0px;">
						<div class="row">
							<div class="col-sm-12 col-md-12 col-sm-12">
								<table align="center" class="table table-bordered table-sm">
									<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
										<td colspan="3" align="center">LHP</td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top" width="15%">Nomor LHP</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?=$header->nomor_lhp?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top" width="15%">Tahun Audit</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?=$header->tahun_audit?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top">Judul LHP</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top"><?=$header->judul_lhp?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top">Satuan Kerja</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<?=$header->satker?>
										</td>
									</tr>
									<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
										<td colspan="3" align="center">Temuan</td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top" width="15%">Judul Temuan</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?=$header->judul_temuan?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top" width="15%">Nilai Temuan</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><b style="color: red;"><?=rupiah($header->nilai_temuan)?></b></td>
									</tr>
									<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
										<td colspan="3" align="center">Rekomendasi</td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top" width="15%">Judul Rekomendasi</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?=$header->rekomendasi_deskripsi?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top" width="15%">Nilai Rekomendasi</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><b style="color: red;"><?=rupiah($header->nilai)?></b></td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
			if (($header->nilai * 1) > 0 && $result_closing) 
			{
				$nilai_rekomendasi = $header->nilai * 1;
				$j_sesuai 		   = $result_closing->jumlah_sesuai * 1;
				$j_belum_sesuai    = $result_closing->jumlah_belum_sesuai * 1;
				$j_belum_tl 	   = $result_closing->jumlah_belum_tl * 1;
				$j_tidak_dapat_tl  = $result_closing->jumlah_tidak_dapat_tl * 1;

				$j_pengurangan     = $j_sesuai + $j_tidak_dapat_tl;

				if ($header->status_tl == 1) 
				{
					$status_recent = 'Sesuai';
					$background_recent = 'green';
					$color_recent = 'white';
				}
				else if ($header->status_tl == 2) 
				{
					$status_recent = 'Belum Sesuai';
					$background_recent = 'orange';
					$color_recent = 'black';
				}
				else if ($header->status_tl == 3) 
				{
					$status_recent = 'Belum Di Tindakanjuti';
					$background_recent = 'gray';
					$color_recent = 'white';
				}
				else if ($header->status_tl == 4) 
				{
					$status_recent = 'Tidak Dapat Di Tindaklanjuti';
					$background_recent = 'red';
					$color_recent = 'white';
				}
				else
				{
					$status_recent = 'Belum Di Tindakanjuti';
					$background_recent = 'gray';
					$color_recent = 'white';
				}
				?>
				<div class="col-sm-6" style="margin-top: -20px !important;">
					<div class="card">
						<div class="card-header">
							<h3 class="card-title"><i class="ion-clipboard"></i> Saldo Tindak Lanjut</h3>
						</div>
						<div class="card-body" style="padding: 10px 0px;">
							<div class="row">
								<div class="col-sm-12 col-md-12 col-sm-12">
									<table align="center" class="table table-bordered table-sm">
										<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
											<td colspan="4" align="center"><b style="color: red;font-size: xx-large;">Rp. <?=rupiah($header->nilai - $j_pengurangan)?></b></td>
										</tr>
										<?php
										$total_nilai_tl = 0;
										$no_tl_closing = 1;
										foreach ($result2 as $row_closing) 
										{
											if ($row_closing->closing == 1) 
											{
												$total_nilai_tl += $row_closing->sesuai + $row_closing->tidak_dapat_tl;
												if ($row_closing->status_tl == 1) 
												{
													$status_closing = 'Sesuai';
													$background_closing = 'green';
													$color_closing = 'white';
												}
												else if ($row_closing->status_tl == 2) 
												{
													$status_closing = 'Belum Sesuai';
													$background_closing = 'orange';
													$color_closing = 'black';
												}
												else if ($row_closing->status_tl == 3) 
												{
													$status_closing = 'Belum Di Tindakanjuti';
													$background_closing = 'gray';
													$color_closing = 'black';
												}
												else if ($row_closing->status_tl == 4) 
												{
													$status_closing = 'Tidak Dapat Di Tindaklanjuti';
													$background_closing = 'red';
													$color_closing = 'white';
												}
												?>
												<tr style="font-size: 14px;">
													<td valign="top" width="1%" align="center"><?=$no_tl_closing++?>.</td>
													<td valign="top" width="30%"><?=tanggal($row_closing->tanggal)?></td>
													<td valign="top" align="center" width="auto"><span class="badge" style="background: <?=$background_closing?>;color: <?=$color_closing?>;"><?=$status_closing?></span></td>
													<td align="right" valign="top" style="color: green;font-style: italic;">Rp. <?=rupiah($row_closing->sesuai + $row_closing->tidak_dapat_tl)?></td>
												</tr>
												<?php
											}
										}
										?>
										<tr style="font-size: 14px;font-weight: 800;">
											<td valign="top" colspan="3" align="center">Total Nilai TL</td>
											<td align="right" valign="top">Rp. <?=rupiah($total_nilai_tl)?></td>
										</tr>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-sm-6" style="margin-top: -20px !important;">
					<div class="card">
						<div class="card-header">
							<h3 class="card-title"><i class="ion-clipboard"></i> Penetapan Status Tindak Lanjut Saat Ini</h3>
						</div>
						<div class="card-body" style="padding: 10px 0px;">
							<div class="row">
								<div class="col-sm-12 col-md-12 col-sm-12">
									<table align="center" class="table table-bordered table-sm" style="font-size: 14px;">
										<tr>
											<td>Penetapan Status</td>
											<td width="1%">:</td>
											<td><span class="badge" style="background: <?=$background_recent?>;color: <?=$color_recent?>;"><?=$status_recent?></span></td>
										</tr>
										<tr>
											<td>Nilai Sesuai</td>
											<td width="1%">:</td>
											<td><?=rupiah($header->sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum Sesuai</td>
											<td width="1%">:</td>
											<td><?=rupiah($header->belum_sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum TL</td>
											<td width="1%">:</td>
											<td><?=rupiah($header->belum_tl)?></td>
										</tr>
										<tr>
											<td>Nilai Tidak Dapat TL</td>
											<td width="1%">:</td>
											<td><?=rupiah($header->tidak_dapat_tl)?></td>
										</tr>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
			}
			?>
			<div class="col-sm-12" style="margin-top: -20px !important;">
				<?php
				if ($result) 
				{
					if($result->status == 1){
						$status = "Telah Diajukan";
						$background = "orange";
						$color      = "black";
					}else if($result->status == 2){
						$status = "Telah Diajukan Ke Satker";
						$background = "orange";
						$color      = "black";
					}else if($result->status == 3){
						$status = "Telah Diclosing & Disetujui";
						$background = "#28a745";
						$color      = "white";
					}else if($result->status == 4){
						if ($result->closing == 0) 
						{
							$status = "Telah Dikembalikan & Tidak Disetujui Satker";
							$background = "red";
							$color      = "white";
						}
						else
						{
							$status = "Telah Diclosing & Disetujui";
							$background = "#28a745";
							$color      = "white";
						}
					}else if($result->status == 5){
						$status = "Telah Diajukan Ke Inspektorat";
						$background = "orange";
						$color      = "black";
					}else if($result->status == 6){
						$status = "Pengajuan Revisi Oleh Satker";
						$background = "red";
						$color      = "white";
					}else{
						$status = "Belum Diajukan";
						$background = "#dee2e6";
						$color      = "black";
					}
					?>

					<div class="row">
						<div class="col-sm-12 mb-2">
							<table align="center" class="table table-bordered table-sm">
								<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
									<td colspan="3" align="center">Tindak Lanjut Hasil Pengawasan</td>
								</tr>
								<tr style="font-size: 14px;">
									<td valign="top" width="15%">Tanggal TL</td>
									<td align="center" valign="top" width="2%">:</td>
									<td colspan="4"><?=tanggal($result->tanggal)?></td>
								</tr>
								<tr style="font-size: 14px;">
									<td valign="top" width="15%">Uraian TL</td>
									<td align="center" valign="top" width="2%">:</td>
									<td colspan="4"><?=$result->deskripsi?></td>
								</tr>
								<tr style="font-size: 14px;">
									<td valign="top" width="15%">Tanggal Renaksi</td>
									<td align="center" valign="top" width="2%">:</td>
									<td colspan="4"><?=tanggal($result->tanggal)?></td>
								</tr>
								<tr style="font-size: 14px;">
									<td valign="top" width="15%">Uraian Renaksi</td>
									<td align="center" valign="top" width="2%">:</td>
									<td colspan="4"><?=$result->rencana_aksi?></td>
								</tr>
								<tr style="font-size: 14px;">
									<td valign="top" width="15%">Nilai TL</td>
									<td align="center" valign="top" width="2%">:</td>
									<td colspan="4"><b><i style="color: green;"><?=$result->currency?></i> <?=rupiah($result->nilai)?></b></td>
								</tr>
								<tr style="font-size: 14px;">
									<td valign="top" width="15%">Created By</td>
									<td align="center" valign="top" width="2%">:</td>
									<td colspan="4"><?=$result->created_nama?></td>
								</tr>
								<tr style="font-size: 14px;">
									<td valign="top" width="15%">Status</td>
									<td align="center" valign="top" width="2%">:</td>
									<td colspan="4"><span class="badge" style="background: <?=$background?>;color: <?=$color?>"><?=$status?></span></td>
								</tr>
							</table>
						</div>
						<div class="col-sm-6 mb-2">
							<center>
								<h6><i class="fas fa-building mr-1" style="color: green;"></i> Penetapan Status Sekretaris Inspektorat</h6>
								<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
							</center>

							<?php
							if ($result->status == 4) 
							{
								if ($sekretaris_rev) 
								{
									if ($sekretaris_rev->status == 1) 
									{
										$status_ses = 'Sesuai';
									}
									else if ($sekretaris_rev->status == 2) 
									{
										$status_ses = 'Belum Sesuai';
									}
									else if ($sekretaris_rev->status == 3) 
									{
										$status_ses = 'Belum Di Tindakanjuti';
									}
									else if ($sekretaris_rev->status == 4) 
									{
										$status_ses = 'Tidak Dapat Di Tindaklanjuti';
									}
									?>
									<table class="table table-bordered table-sm" style="font-size: 14px;color: #b7b7b7;">
										<tr style="background: aliceblue;">
											<td colspan="3" align="center"><b>Semula :</b></td>
										</tr>
										<tr>
											<td>Penetapan Status</td>
											<td width="1%">:</td>
											<td style="text-decoration: line-through;"><span class="badge"><?=$status_ses?></span></td>
										</tr>
										<tr>
											<td>Tanggal Penetapan Status</td>
											<td width="1%">:</td>
											<td style="text-decoration: line-through;"><?=tanggal($sekretaris_rev->tanggal)?></td>
										</tr>
										<tr>
											<td>Nilai Sesuai</td>
											<td width="1%">:</td>
											<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($sekretaris_rev->sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum Sesuai</td>
											<td width="1%">:</td>
											<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($sekretaris_rev->belum_sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum TL</td>
											<td width="1%">:</td>
											<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($sekretaris_rev->belum_tl)?></td>
										</tr>
										<tr>
											<td>Nilai Tidak Dapat TL</td>
											<td width="1%">:</td>
											<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($sekretaris_rev->tidak_dapat_tl)?></td>
										</tr>
									</table>
									<?php
								}
								else
								{
									?>
									<table class="table table-bordered table-sm" style="font-size: 14px;color: #b7b7b7;">
										<tr style="background: aliceblue;">
											<td colspan="3" align="center"><b>Semula :</b></td>
										</tr>
										<tr>
											<td align="center">
												<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
													<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
													<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Sekretaris Inspektorat</p>
												</div>
											</td>
										</tr>
									</table>
									<?php
								}

								if ($sekretaris) 
								{
									if ($sekretaris->status == 1) 
									{
										$status_ses = 'Sesuai';
										$background_ses = 'green';
										$color_ses = 'white';
									}
									else if ($sekretaris->status == 2) 
									{
										$status_ses = 'Belum Sesuai';
										$background_ses = 'orange';
										$color_ses = 'black';
									}
									else if ($sekretaris->status == 3) 
									{
										$status_ses = 'Belum Di Tindakanjuti';
										$background_ses = 'gray';
										$color_ses = 'black';
									}
									else if ($sekretaris->status == 4) 
									{
										$status_ses = 'Tidak Dapat Di Tindaklanjuti';
										$background_ses = 'red';
										$color_ses = 'white';
									}
									?>
									<table class="table table-bordered table-sm" style="font-size: 14px;">
										<tr style="background: aliceblue;">
											<td colspan="3" align="center"><b>Menjadi :</b></td>
										</tr>
										<tr>
											<td>Penetapan Status</td>
											<td width="1%">:</td>
											<td><span class="badge" style="background: <?=$background_ses?>;color: <?=$color_ses?>;"><?=$status_ses?></span></td>
										</tr>
										<tr>
											<td>Tanggal Penetapan Status</td>
											<td width="1%">:</td>
											<td><?=tanggal($sekretaris->tanggal)?></td>
										</tr>
										<tr>
											<td>Nilai Sesuai</td>
											<td width="1%">:</td>
											<td style="color: green;font-weight: 800;"><?=rupiah($sekretaris->sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum Sesuai</td>
											<td width="1%">:</td>
											<td style="color: orange;font-weight: 800;"><?=rupiah($sekretaris->belum_sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum TL</td>
											<td width="1%">:</td>
											<td style="color: gray;font-weight: 800;"><?=rupiah($sekretaris->belum_tl)?></td>
										</tr>
										<tr>
											<td>Nilai Tidak Dapat TL</td>
											<td width="1%">:</td>
											<td style="color: red;font-weight: 800;"><?=rupiah($sekretaris->tidak_dapat_tl)?></td>
										</tr>
									</table>
									<?php
								}
								else
								{
									?>
									<table class="table table-bordered table-sm" style="font-size: 14px;">
										<tr style="background: aliceblue;">
											<td colspan="3" align="center"><b>Menjadi :</b></td>
										</tr>
										<tr>
											<td align="center">
												<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
													<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
													<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Sekretaris Inspektorat</p>
												</div>
											</td>
										</tr>
									</table>
									<?php
								}
							}
							else
							{
								if ($sekretaris) 
								{
									if ($sekretaris->status == 1) 
									{
										$status_ses = 'Sesuai';
										$background_ses = 'green';
										$color_ses = 'white';
									}
									else if ($sekretaris->status == 2) 
									{
										$status_ses = 'Belum Sesuai';
										$background_ses = 'orange';
										$color_ses = 'black';
									}
									else if ($sekretaris->status == 3) 
									{
										$status_ses = 'Belum Di Tindakanjuti';
										$background_ses = 'gray';
										$color_ses = 'black';
									}
									else if ($sekretaris->status == 4) 
									{
										$status_ses = 'Tidak Dapat Di Tindaklanjuti';
										$background_ses = 'red';
										$color_ses = 'white';
									}
									?>
									<table class="table table-bordered table-sm" style="font-size: 14px;">
										<tr>
											<td>Penetapan Status</td>
											<td width="1%">:</td>
											<td><span class="badge" style="background: <?=$background_ses?>;color: <?=$color_ses?>;"><?=$status_ses?></span></td>
										</tr>
										<tr>
											<td>Tanggal Penetapan Status</td>
											<td width="1%">:</td>
											<td><?=tanggal($sekretaris->tanggal)?></td>
										</tr>
										<tr>
											<td>Nilai Sesuai</td>
											<td width="1%">:</td>
											<td style="color: green;font-weight: 800;"><?=rupiah($sekretaris->sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum Sesuai</td>
											<td width="1%">:</td>
											<td style="color: orange;font-weight: 800;"><?=rupiah($sekretaris->belum_sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum TL</td>
											<td width="1%">:</td>
											<td style="color: gray;font-weight: 800;"><?=rupiah($sekretaris->belum_tl)?></td>
										</tr>
										<tr>
											<td>Nilai Tidak Dapat TL</td>
											<td width="1%">:</td>
											<td style="color: red;font-weight: 800;"><?=rupiah($sekretaris->tidak_dapat_tl)?></td>
										</tr>
									</table>
									<?php
								}
								else
								{
									?>
									<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
										<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
										<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Sekretaris Inspektorat</p>
									</div>
									<?php
								}
							}
							?>
						</div>
						<div class="col-sm-6 mb-2">
							<center>
								<h6><i class="fas fa-university mr-1" style="color: green;"></i> Penetapan Status Inspektorat</h6>
								<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
							</center>

							<?php
							if ($result->status == 4) 
							{
								if ($inspektorat_rev) 
								{
									if ($inspektorat_rev->status == 1) 
									{
										$status_ir = 'Sesuai';
									}
									else if ($inspektorat_rev->status == 2) 
									{
										$status_ir = 'Belum Sesuai';
									}
									else if ($inspektorat_rev->status == 3) 
									{
										$status_ir = 'Belum Di Tindakanjuti';
									}
									else if ($inspektorat_rev->status == 4) 
									{
										$status_ir = 'Tidak Dapat Di Tindaklanjuti';
									}
									?>
									<table class="table table-bordered table-sm" style="font-size: 14px;color: #b7b7b7;">
										<tr style="background: aliceblue;">
											<td colspan="3" align="center"><b>Semula :</b></td>
										</tr>
										<tr>
											<td>Penetapan Status</td>
											<td width="1%">:</td>
											<td style="text-decoration: line-through;"><span class="badge"><?=$status_ir?></span></td>
										</tr>
										<tr>
											<td>Tanggal Penetapan Status</td>
											<td width="1%">:</td>
											<td style="text-decoration: line-through;"><?=tanggal($inspektorat_rev->tanggal)?></td>
										</tr>
										<tr>
											<td>Nilai Sesuai</td>
											<td width="1%">:</td>
											<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($inspektorat_rev->sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum Sesuai</td>
											<td width="1%">:</td>
											<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($inspektorat_rev->belum_sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum TL</td>
											<td width="1%">:</td>
											<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($inspektorat_rev->belum_tl)?></td>
										</tr>
										<tr>
											<td>Nilai Tidak Dapat TL</td>
											<td width="1%">:</td>
											<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($inspektorat_rev->tidak_dapat_tl)?></td>
										</tr>
									</table>
									<?php
								}
								else
								{
									?>
									<table class="table table-bordered table-sm" style="font-size: 14px;color: #b7b7b7;">
										<tr style="background: aliceblue;">
											<td colspan="3" align="center"><b>Semula :</b></td>
										</tr>
										<tr>
											<td align="center">
												<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
													<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
													<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Inspektorat</p>
												</div>
											</td>
										</tr>
									</table>
									<?php
								}

								if ($inspektorat) 
								{
									if ($inspektorat->status == 1) 
									{
										$status_ir = 'Sesuai';
										$background_ir = 'green';
										$color_ir = 'white';
									}
									else if ($inspektorat->status == 2) 
									{
										$status_ir = 'Belum Sesuai';
										$background_ir = 'orange';
										$color_ir = 'black';
									}
									else if ($inspektorat->status == 3) 
									{
										$status_ir = 'Belum Di Tindakanjuti';
										$background_ir = 'gray';
										$color_ir = 'black';
									}
									else if ($inspektorat->status == 4) 
									{
										$status_ir = 'Tidak Dapat Di Tindaklanjuti';
										$background_ir = 'red';
										$color_ir = 'white';
									}
									?>
									<table class="table table-bordered table-sm" style="font-size: 14px;">
										<tr style="background: aliceblue;">
											<td colspan="3" align="center"><b>Menjadi :</b></td>
										</tr>
										<tr>
											<td>Penetapan Status</td>
											<td width="1%">:</td>
											<td><span class="badge" style="background: <?=$background_ir?>;color: <?=$color_ir?>;"><?=$status_ir?></span></td>
										</tr>
										<tr>
											<td>Tanggal Penetapan Status</td>
											<td width="1%">:</td>
											<td><?=tanggal($inspektorat->tanggal)?></td>
										</tr>
										<tr>
											<td>Nilai Sesuai</td>
											<td width="1%">:</td>
											<td style="color: green;font-weight: 800;"><?=rupiah($inspektorat->sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum Sesuai</td>
											<td width="1%">:</td>
											<td style="color: orange;font-weight: 800;"><?=rupiah($inspektorat->belum_sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum TL</td>
											<td width="1%">:</td>
											<td style="color: gray;font-weight: 800;"><?=rupiah($inspektorat->belum_tl)?></td>
										</tr>
										<tr>
											<td>Nilai Tidak Dapat TL</td>
											<td width="1%">:</td>
											<td style="color: red;font-weight: 800;"><?=rupiah($inspektorat->tidak_dapat_tl)?></td>
										</tr>
									</table>
									<?php
								}
								else
								{
									?>
									<table class="table table-bordered table-sm" style="font-size: 14px;">
										<tr style="background: aliceblue;">
											<td colspan="3" align="center"><b>Menjadi :</b></td>
										</tr>
										<tr>
											<td align="center">
												<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
													<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
													<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Inspektorat</p>
												</div>
											</td>
										</tr>
									</table>
									<?php
								}
							}
							else
							{
								if ($inspektorat) 
								{
									if ($inspektorat->status == 1) 
									{
										$status_ir = 'Sesuai';
										$background_ir = 'green';
										$color_ir = 'white';
									}
									else if ($inspektorat->status == 2) 
									{
										$status_ir = 'Belum Sesuai';
										$background_ir = 'orange';
										$color_ir = 'black';
									}
									else if ($inspektorat->status == 3) 
									{
										$status_ir = 'Belum Di Tindakanjuti';
										$background_ir = 'gray';
										$color_ir = 'black';
									}
									else if ($inspektorat->status == 4) 
									{
										$status_ir = 'Tidak Dapat Di Tindaklanjuti';
										$background_ir = 'red';
										$color_ir = 'white';
									}
									?>
									<table class="table table-bordered table-sm" style="font-size: 14px;">
										<tr>
											<td>Penetapan Status</td>
											<td width="1%">:</td>
											<td><span class="badge" style="background: <?=$background_ir?>;color: <?=$color_ir?>;"><?=$status_ir?></span></td>
										</tr>
										<tr>
											<td>Tanggal Penetapan Status</td>
											<td width="1%">:</td>
											<td><?=tanggal($inspektorat->tanggal)?></td>
										</tr>
										<tr>
											<td>Nilai Sesuai</td>
											<td width="1%">:</td>
											<td style="color: green;font-weight: 800;"><?=rupiah($inspektorat->sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum Sesuai</td>
											<td width="1%">:</td>
											<td style="color: orange;font-weight: 800;"><?=rupiah($inspektorat->belum_sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum TL</td>
											<td width="1%">:</td>
											<td style="color: gray;font-weight: 800;"><?=rupiah($inspektorat->belum_tl)?></td>
										</tr>
										<tr>
											<td>Nilai Tidak Dapat TL</td>
											<td width="1%">:</td>
											<td style="color: red;font-weight: 800;"><?=rupiah($inspektorat->tidak_dapat_tl)?></td>
										</tr>
									</table>
									<?php
								}
								else
								{
									?>
									<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
										<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
										<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Inspektorat</p>
									</div>
									<?php
								}
							}
							?>
						</div>
					</div>
					<?php
				}
				else
				{
					?>
					<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;">
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
						<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Data Tindak Lanjut Belum Tersedia</p>
					</div>
					<?php
				}
				?>
			</div>
			<div class="col-sm-12" style="margin-top: -20px !important;">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="ion-clipboard"></i> Approval TL (Checklist pada kolom dibawah)</h3>
					</div>
					<div class="card-body" style="padding: 10px 0px;">
						<div class="row">
							<div class="col-sm-12 col-md-12 col-sm-12">
								<!-- <?php
								if ($header->status_tl == 1) 
								{
									$status_final = 'Sesuai';
									$background_final = 'green';
									$color_final = 'white';
								}
								else if ($header->status_tl == 2) 
								{
									$status_final = 'Belum Sesuai';
									$background_final = 'orange';
									$color_final = 'black';
								}
								else if ($header->status_tl == 3) 
								{
									$status_final = 'Belum Di Tindakanjuti';
									$background_final = 'gray';
									$color_final = 'black';
								}
								else if ($header->status_tl == 4) 
								{
									$status_final = 'Tidak Dapat Di Tindaklanjuti';
									$background_final = 'red';
									$color_final = 'white';
								}
								else
								{
									$status_final = 'Belum Di Tindakanjuti';
									$background_final = 'gray';
									$color_final = 'black';
								}
								?>
								<table align="center" class="table table-bordered table-sm">
									<tr style="font-size: x-large;background: <?=$background_final?>;color: <?=$background_final?>;font-weight: 800;">
										<td align="center"><?=$status_final?></td>
									</tr>
								</table> -->
								<table width="100%">
									<tr>
										<td align="center">
											<input type="checkbox" style="width: 30px;height: 30px;vertical-align: middle;margin-top: -10px;"><b style="font-size: 18pt;color: green;"> Setuju</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											<input type="checkbox" style="width: 30px;height: 30px;vertical-align: middle;margin-top: -10px;"><b style="font-size: 18pt;color: red;"> Tidak Setuju</b>
										</td>
									</tr>
								</table>
								
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</section>

<script>
	$.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/sweetalert2/sweetalert2.min.js"></script>
<!-- Summernote -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/summernote/summernote-bs4.min.js"></script>
<!-- bs-custom-file-input -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<!-- Toastr -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/toastr/toastr.min.js"></script>
<!-- Select2 -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/select2/js/select2.full.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/moment/moment.min.js"></script>
<!-- InputMask -->
<script src="<?php echo base_url(); ?>assets/js/hoe.js"></script>
<script src="<?php echo base_url(); ?>assets/js/meio.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery.loadTemplate-1.4.1.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/dist/js/demo.js"></script>
<!-- DataTables -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.1.2/js/dataTables.fixedHeader.min.js"></script>