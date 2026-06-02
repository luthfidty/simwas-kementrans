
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
	.fcorange {
		color: #f96d01;
	}
	.bgorange {
		background: #f96d01;
	}
	.fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
	.fcdarkblue {
		color: darkblue;
	}
	.box-border {
		position: initial !important;
		border: 1px solid #cccccc;
		box-shadow: rgb(3 18 26 / 20%) 0px 1px 2px;
		margin-bottom: 15px;
		border-radius: 6px !important;
	}
	.content-list::-webkit-scrollbar {
		display: none;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.card-header-title {
		position: absolute;
		bottom: 8px;
	}
	.img-circle-sm {
		width: 30px;height: 30px;border-radius: 10px;
	}
	.tvalign {
		vertical-align: middle !important;
	}
	#map {
		width: 100%;
		height: 200px;
	}
	.gmnoprint {
		display: none;
	}
	.lha {
		font-family: Arial, Helvetica, sans-serif;
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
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
		margin: 0 0 1em;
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
	.table tr {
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
	.tr-spj:hover {
		background: #42DCA3;
		cursor: pointer;
		color: white;
		font-weight: 800;
	}
	.tr-spj {
		background: aliceblue;
		cursor: pointer;
	}
	.tr-my-spj {
		background: lightseagreen !important;
		color: white !important;
		font-weight: 400;
	}
	.bukti-spj {
		border-bottom: 1px dashed #b2b2b2;
	}
	.bukti-spj:hover {
		background: aliceblue;
		cursor: pointer;
	}
	.nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
		color: #fd7e14;
		font-weight: 800;
		border-top: 2px solid;
	}
	.card-primary.card-outline-tabs>.card-header a.active {
		color: #212529;
		border-top: 3px solid #212529;
		font-weight: 800;
	}

	.alert-danger {
		color: white;
		-webkit-animation: danger 1000ms infinite;
		-moz-animation: danger 1000ms infinite;
		-o-animation: danger 1000ms infinite;
		animation: danger 1000ms infinite;
	}

	@-webkit-keyframes danger {
		0% { background-color: #f86d7a; -webkit-box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; -webkit-box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; -webkit-box-shadow: 0 0 3px #f86d7a; }
	}

	@-moz-keyframes danger {
		0% { background-color: #f86d7a; -moz-box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; -moz-box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; -moz-box-shadow: 0 0 3px #f86d7a; }
	}

	@-o-keyframes danger {
		0% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
	}

	@keyframes danger {
		0% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
	}

	.alert-primary {
		-webkit-animation: primary 1000ms infinite;
		-moz-animation: primary 1000ms infinite;
		-o-animation: primary 1000ms infinite;
		animation: primary 1000ms infinite;
	}

	@-webkit-keyframes primary {
		0% { background-color: #0069d9; -webkit-box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; -webkit-box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; -webkit-box-shadow: 0 0 3px #0069d9; }
	}

	@-moz-keyframes primary {
		0% { background-color: #0069d9; -moz-box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; -moz-box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; -moz-box-shadow: 0 0 3px #0069d9; }
	}

	@-o-keyframes primary {
		0% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
	}

	@keyframes primary {
		0% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
	}

	.alert-warning {
		-webkit-animation: warning 1000ms infinite;
		-moz-animation: warning 1000ms infinite;
		-o-animation: warning 1000ms infinite;
		animation: warning 1000ms infinite;
	}

	@-webkit-keyframes warning {
		0% { background-color: #f27c21; -webkit-box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; -webkit-box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; -webkit-box-shadow: 0 0 3px #f27c21; }
	}

	@-moz-keyframes warning {
		0% { background-color: #f27c21; -moz-box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; -moz-box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; -moz-box-shadow: 0 0 3px #f27c21; }
	}

	@-o-keyframes warning {
		0% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
	}

	@keyframes warning {
		0% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
	}

	.alert-success {
		-webkit-animation: success 1000ms infinite;
		-moz-animation: success 1000ms infinite;
		-o-animation: success 1000ms infinite;
		animation: success 1000ms infinite;
	}

	@-webkit-keyframes success {
		0% { background-color: #28a745; -webkit-box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; -webkit-box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; -webkit-box-shadow: 0 0 3px #28a745; }
	}

	@-moz-keyframes success {
		0% { background-color: #28a745; -moz-box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; -moz-box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; -moz-box-shadow: 0 0 3px #28a745; }
	}

	@-o-keyframes success {
		0% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
	}

	@keyframes success {
		0% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
	}
	tr[aria-expanded="true"]{
		background-color: #42DCA3;
		color: white;
		font-weight: 800;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	dl, ol, ul {
		padding-left: 1rem;
		margin-top: 0;
		margin-bottom: 0.5rem;
	}
	.square-indicator {
		width: 10px;
		height: 10px;
		display: inline-block;
	}
	.border-dot {
		border: 1px dashed grey;
	}
	.products-list>.item {
		padding: 0;
		padding-top: 0.50rem;
		padding-bottom: 0.50rem;
		border-bottom:1px #ccc dashed;
		border-radius:0;
		background: whitesmoke;
	}
	.products-list .product-img {
		float: left;
	}
	.products-list .product-title {
		color: #007bff;
		font-weight: 200;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}
	.products-list .product-info {
		margin-left: 100px;
	}
	.item-attachment-label {
		padding: 0;
		line-height: 50px;
		width: 90px;
		height: 50px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 14px;
		color: #5e6c84;
		background: rgba(9,30,66,.04);
		margin-right: 10px;
		margin-left: 10px;
		font-family: sans-serif;
	}
	.ul-attachment {
		max-height : 300px;
		overflow:auto;
		margin-bottom: 10px;
		border-radius: 5px;
	}
</style>
<?php
function tanggal_indo($tanggal, $cetak_hari = false){
	$hari = array ( 1 =>    'Senin',
		'Selasa',
		'Rabu',
		'Kamis',
		'Jumat',
		'Sabtu',
		'Minggu'
	);

	$bulan = array (1 =>   'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	$split    = explode('-', $tanggal);
	$tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];

	if ($cetak_hari) {
		$num = date('N', strtotime($tanggal));
		return $hari[$num] . ', ' . $tgl_indo;
	}
	return $tgl_indo;
}

if ($akses_ppk)
{
	if ($header->status == 0 || $header->status == 2 || $header->status == 4 || $header->status == 7)
	{
		$akses_manage = true;
	}
	else
	{
		$akses_manage = false;
	}
}
else if ($akses_bendahara)
{
	if ($header->status == 0 || $header->status == 4 || $header->status == 5)
	{
		$akses_manage = true;
	}
	else
	{
		$akses_manage = false;
	}
}
else
{
	if ($header->status == 0 || $header->status == 4)
	{
		$akses_manage = true;
	}
	else
	{
		$akses_manage = false;
	}
}
?>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<section class="content ffRoboto fw200">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs14 mt-2"><i class="fa fa-info mr-1 fcred"></i> Harap cek kembali data di bawah ini sebelum disimpan.</h3>
						<?php
						if ($lock == false)
                        {
                            ?>
                            <div class="card-tools">
                                <button type="button" class="btn btn-success btn-sm share-whatsapp"><i class="fa fa-whatsapp"></i> Reminder WhatsApp<span class="ml-1 ffSystemUi fw800 dnone" id="timer-whatsapp"></span></button>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-default btn-sm"><i class="ion-android-settings"></i> Action</button>
                                    <button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
                                        <span class="sr-only">Toggle Dropdown</span>
                                        <div class="dropdown-menu" role="menu">
                                            <a class="dropdown-item action-cetak-all fs14 fw200 hr-dash" title="Cetak Semua SPJ"><i class="fa fa-print mr-2"></i> Cetak Semua SPJ</a>
											<?php
											if ($akses_ppk || $akses_bendahara || $this->auth->role_id() == 5 || $this->auth->role_id() == 8 || $this->auth->role_id() == 1)
											{
												if ($this->auth->role_id() != 8) {
													?>
                                            		<a class="dropdown-item action-ubah-periode fs14 fw200 hr-dash" title="Ubah Periode"><i class="fa fa-calendar mr-2"></i> Ubah Periode Pengajuan</a>
													<a class="dropdown-item fs14 fw200 hr-dash export-cms-bri" title="Export Bahan CMS BRI"><i class="fa fa-file-excel-o mr-2"></i> Export Bahan CMS BRI</a>
													<a class="dropdown-item fs14 fw200 hr-dash export-cms-bri2" title="Export Bahan CMS BRI V.2"><i class="fa fa-file-excel-o mr-2"></i> Export Bahan CMS BRI V.2</a>
													<?php
												}
											}
											?>
                                            <?php
                                            if ($header->status == 0 || $header->status == 4 || $header->status == 2 && $akses_ppk || $header->status == 7 && $akses_ppk)
                                            {
                                                ?>
                                                <a class="dropdown-item action-hapus-all fs14 fw200 hr-dash" title="Hapus Semua SPJ"><i class="fas fa-trash-alt fcred mr-2"></i> Hapus Semua SPJ</a>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                    </button>
                                </div>
                            </div>
                            <?php
                        }
						?>
					</div>
					<div class="card-body fs14 content-list pb-0" style="overflow: auto;">
						<div class="row">
                            <div class="col-sm-7">
                                <div class="form-group row mb-0">
                                    <label class="col-sm-3">Tahun Anggaran</label>
                                    <div class="col-sm-9">
                                        <p class="fcgrey fw200"><?=$header->tahun_anggaran?></p>
                                    </div>
                                </div>
								<div class="form-group row mb-0">
                                    <label class="col-sm-3">Periode Pembayaran</label>
                                    <div class="col-sm-9">
                                        <p class="fcgrey fw200"><?=getRangeBulanTahun($header->periode_awal, $header->periode_akhir)?></p>
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <label class="col-sm-3">Jenis Belanja</label>
                                    <div class="col-sm-9">
                                        <p class="fcgrey fw200"><?=$header->jenis_belanja_akun?> - <?=$header->jenis_belanja?></p>
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <label class="col-sm-3">Sub Jenis Belanja</label>
                                    <div class="col-sm-9">
                                        <p class="fcgrey fw200"><?=$header->jenis_belanja_sub_akun?> - <?=$header->jenis_belanja_sub?></p>
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <label class="col-sm-3">Detail Jenis Belanja</label>
                                    <div class="col-sm-9">
                                        <p class="fcgrey fw200"><?=$header->jenis_belanja_sub_detail?></p>
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <label class="col-sm-3">Nomor SK</label>
                                    <div class="col-sm-9">
                                        <p class="fcgrey fw200">
                                            <?=$master->nomor?>
                                        </p>
                                    </div>
                                </div>
								<div class="form-group row mb-0">
                                    <label class="col-sm-3">Uraian SK</label>
                                    <div class="col-sm-9">
                                        <p class="fcgrey fw200">
                                            <?=$master->uraian?>
                                        </p>
                                    </div>
                                </div>
								<div class="form-group row mb-2">
                                    <label class="col-sm-3">Uraian SPJ</label>
                                    <div class="col-sm-9">
                                        <p class="fcgrey fw200">
                                            <?=$header->uraian?>
											<?php 
											if ($this->auth->role_id() != 20) 
											{
												if ($header->status == 0 || $header->status == 4 || $akses_ppk || $akses_bendahara)
												{
													?>
													<a class="btn badge badge-primary action-ubah-judul" title="Ubah Judul SPJ"><i class="fa fa-pencil fcwhite"></i> <b class="fcwhite">Ubah</b></a>
													<?php
												}
											}
											?>
                                        </p>
                                    </div>
                                </div>
                            </div>
							<?php
							if ($header->status == 0 || $header->status == 1 || $header->status == 4) {
								?>
								<?php
							} else {
								?>
								<div class="col-sm-5">
									<div class="form-group row">
										<label class="col-sm-4">Nomor Bukti</label>
										<div class="col-sm-8">
											<input type="text" name="nomor_bukti" value="<?=$header->nomor_bukti?>" class="form-control form-control-sm" placeholder="Nomor Bukti" <?=$readonly?>>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-4">MAK</label>
										<div class="col-sm-8">
											<input type="text" name="mak" value="<?=$header->mak?>" class="form-control form-control-sm" placeholder="MAK" <?=$readonly?>>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-4">Akun</label>
										<div class="col-sm-8">
											<input type="text" name="akun" value="<?=$header->akun?>" class="form-control form-control-sm" placeholder="Akun" <?=$readonly?>>
										</div>
									</div>
									<div class="form-group row mb-0">
										<label class="col-sm-4">Keterangan Lain</label>
										<div class="col-sm-8">
											<textarea name="keterangan_lain" class="form-control form-control-sm" placeholder="Keterangan Lain" rows="4" <?=$readonly?>><?=$header->keterangan_lain?></textarea>
										</div>
									</div>
								</div>
								<?php
							}
							?>
							<div class="col-sm-12">
								<div class="form-group row mb-2 mt-2">
									<div class="col-sm-12">
										<ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
											<li class="nav-item">
												<a class="nav-link fcgrey active" id="spdactive-tab" data-toggle="pill" href="#spdactive" role="tab" aria-controls="spdactive" aria-selected="true"><i class="fa fa-check-circle mr-1"></i> SPJ Active (<?=rupiah2(COUNT($detail_pelaksana))?>)</a>
											</li>
											<li class="nav-item">
												<a class="nav-link fcgrey" id="spdwaiting-tab" data-toggle="pill" href="#spdwaiting" role="tab" aria-controls="spdwaiting" aria-selected="false"><i class="fa fa-clock-o mr-1"></i> SPJ Waiting (<?=rupiah2(COUNT($detail_pelaksana_waiting) + COUNT($detail_pelaksana_waiting2))?>)</a>
											</li>
											<li class="nav-item ml-1" style="align-self:center;">
												<div style="border: 1px dashed #ccc;padding: 5px 10px;">
													<span><b>Indikator : </b></span>
													<span class="alert-primary square-indicator ml-1"></span> <i class="fcgrey">Lebih dari dua SK</i>
												</div>
											</li>
										</ul>
										<div class="tab-content" id="custom-content-below-tabContent">
											<div class="tab-pane fade active show" id="spdactive" role="tabpanel" aria-labelledby="spdactive-tab">
												<table class="table table-sm table-bordered table-hover" id="datatable" width="100%">
													<thead>
														<tr style="background: aliceblue;">
															<td align="center">No.</td>
															<td align="center">Nama</td>
															<td align="center">Tarif PPh</td>
															<td align="center">Jabatan</td>
															<td align="center">Jumlah Bulan</td>
															<td align="center">Honor Perbulan</td>
															<td align="center">Jumlah Kotor</td>
															<td align="center">PPh21</td>
															<td align="center">Jumlah Bersih</td>
															<?php
															if ($header->status == 2 || $header->status == 7)
															{
																if ($akses_ppk)
																{
																	?>
																	<td align="center">Verifikasi <input type="checkbox" name="sesuai_all" value="1" class="form-control cb-sesuai-all" style="width: 17px;height: 17px;cursor: pointer;" <?php if (!$cek_user_verifikasi) { echo "checked"; } ?>></td>
																	<?php
																}
															}
															else if ($header->status == 5)
															{
																if ($akses_bendahara || $this->auth->role_id() == 5 || $this->auth->role_id() == 14)
																{
																	?>
																	<td align="center">Bayar <input type="checkbox" name="bayar_all" value="1" class="form-control cb-bayar-all" style="width: 17px;height: 17px;cursor: pointer;" <?php if (!$cek_user_bayar) { echo "checked"; } ?>></td>
																	<?php
																}
															}
															?>
															<?php
															if ($lock == false)
															{
																?>
																<td align="center">Aksi</td>
																<?php
															}
															?>
														</tr>
													</thead>
													<tbody>
														<?php
														$no_pelaksana  = 1;
														$tkotor  = 0;
														$tpph21  = 0;
														$tbersih = 0;
														if ($detail_pelaksana)
														{
															foreach ($detail_pelaksana as $row)
															{
                                                                $tkotor  += $row->total_kotor;
                                                                $tpph21  += $row->total_pph21;
                                                                $tbersih += $row->total_bersih;

																if ($row->my_user == $this->auth->user_id())
																{
																	$bgCurrentSpj    = 'tr-my-spj';
																	$fcolor          = 'white';
																	$icatatancolor   = 'fcwhite';
																	$ivisumcolor     = 'fcwhite';
																	$isignaturecolor = 'fcwhite';
																}
																else
																{
																	$bgCurrentSpj    = '';
																	$fcolor          = $fcolor;
																	$icatatancolor   = 'fcred';
																	$ivisumcolor     = 'fcprimary';
																	$isignaturecolor = 'fcgreen';
																}

																// CHECK DOUBLE SPJ
																$spj_double = $this->spj_sk_detail_model->cek_double_spj($spj_sk_id, $row->pegawai_id, $row->periode_awal, $row->periode_akhir);

																if (COUNT($spj_double) > 1)
																{
																	$spj_class_tr    = 'alert-primary square-indicator show-spj';
																	$spj_show_double = true;
																}
																else
																{
																	$spj_class_tr    = '';
																	$spj_show_double = false;
																}
																?>
																<tr class="<?=$bgCurrentSpj?>">
																	<td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
																	<td data-toggle="collapse" data-target="#tr-<?=$sk_master_id?>-<?=$spj_sk_id?>-<?=$row->id?>" aria-expanded="false" aria-controls="tr-<?=$sk_master_id?>-<?=$spj_sk_id?>-<?=$row->id?>" class="accordion-toggle tvalign open-detail"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?php if ($spj_show_double == true) { echo '<span class="'.$spj_class_tr.'" id="'.$row->id.'|'.$row->pegawai_id.'|'.$row->periode_awal.'|'.$row->periode_akhir.'" title="Lihat SPJ Lain"></span>'; }?> <?php if ($show_double == true) { echo '<span class="'.$class_tr.'" id="'.$row->auditor_id.'" title="Lihat SK Lain"></span>'; }?> <?=$row->pegawai_nama?> <?php if (trim($row->catatan_ppk) != '' || trim($row->catatan_bendahara) != '') { echo '<i class="ion-clipboard '.$icatatancolor.' fw800 fs16 ml-1" title="Terdapat Catatan"></i></span>'; }?> <?php if ($lampiran_visum) { echo '<i class="fa fa-vimeo '.$ivisumcolor.' fw800 fs16 ml-1" title="Visum Tersedia"></i>'; } ?> <?php if ($row->ttd == 1) { echo '<i class="fas fa-signature '.$isignaturecolor.' fw800 fs16 ml-1" title="Sudah Tanda Tangan"></i>'; } ?> <i class="fa fa-caret-down mt-2 fcorange" style="float: right;"></i></td>
																	<td align="center" width="8%" class="tvalign"><?=$row->tarif_pph21 * 1?>%</td>
																	<td align="center" width="8%" class="tvalign"><?=$row->sk_jabatan_nama?></td>
																	<td align="center" width="8%" class="tvalign"><?=rupiah2($row->jangka_waktu)?></td>
																	<td align="right" width="8%" class="tvalign"><?=rupiah2($row->tarif_honor)?></td>
																	<td align="right" width="8%" class="tvalign <?=$bgCurrentSpj?>" style="background: aliceblue;"><?=rupiah2($row->total_kotor)?></td>
																	<td align="right" width="8%" class="tvalign"><?=rupiah2($row->total_pph21)?></td>
																	<td align="right" width="8%" class="tvalign"><?=rupiah2($row->total_bersih)?></td>
																	<?php
																	if ($header->status == 2 || $header->status == 7)
																	{
																		if ($akses_ppk)
																		{
																			?>
																			<td align="center" class="tvalign"><input type="checkbox" name="sesuai[]" value="1" class="form-control cb-sesuai" id="cb-sesuai-<?=$row->id?>" style="width: 16px;height: 16px;cursor: pointer;" <?php if ($row->verifikasi == 1) { echo"checked"; } ?>><?php if ($row->verifikasi == 1) { echo $row->verifikator; } ?></td>
																			<?php
																		}
																	}
																	else if ($header->status == 5)
																	{
																		if ($akses_bendahara || $this->auth->role_id() == 5 || $this->auth->role_id() == 14)
																		{
																			?>
																			<td align="center" class="tvalign"><input type="checkbox" name="bayar[]" value="1" class="form-control cb-bayar" id="cb-bayar-<?=$row->id?>" style="width: 16px;height: 16px;cursor: pointer;" <?php if ($row->bayar == 1) { echo"checked"; } ?>></td>
																			<?php
																		}
																	}
																	?>

																	<?php
																	if ($this->auth->role_id() == 20) 
																	{
																		?>
																		<td align="center" width="10%" class="tvalign">
																			<div class="btn-group">
																				<button type="button" class="btn btn-default btn-sm">Tools</button>
																				<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																					<span class="sr-only">Toggle Dropdown</span>
																					<div class="dropdown-menu" role="menu">
																						<?php
																						if ($lampiran_pelaksana)
																						{
																							?>
																							<a class="dropdown-item hr-dash fs14 fw200 download-lampiran" id="<?=$row->id?>" title="Download Semua Lampiran"><i class="fa fa-download fcorange mr-2"></i> Download Semua Lampiran</a>
																							<?php
																						}
																						?>
																						<a class="dropdown-item hr-dash fs14 fw200 cetak-pengajuan-spj" id="<?=$row->id?>" title="Cetak Pengajuan SPJ"><i class="fa fa-print mr-2"></i> Cetak Pengajuan SPJ</a>
																					</div>
																				</button>
																			</div>
																		</td>
																		<?php
																	}
																	else
																	{
																		if ($lock == false)
																		{
																			?>
																			<td align="center" width="10%" class="tvalign">
																				<div class="btn-group">
																					<button type="button" class="btn btn-default btn-sm">Tools</button>
																					<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																						<span class="sr-only">Toggle Dropdown</span>
																						<div class="dropdown-menu" role="menu">
																							<?php
																							if ($header->status == 2 || $header->status == 7)
																							{
																								if ($akses_ppk)
																								{
																									?>
																									<a class="dropdown-item hr-dash fs14 fw200 add-note-ppk" id="<?=$row->id?>" title="Tambahkan Catatan PPK"><i class="fa fa-sticky-note-o fcgreen mr-2"></i> Tambahkan Catatan PPK</a>
																									<?php
																								}
																							}
																							else if ($header->status == 5)
																							{
																								if ($akses_bendahara)
																								{
																									?>
																									<a class="dropdown-item hr-dash fs14 fw200 add-note-bendahara" id="<?=$row->id?>" title="Tambahkan Catatan Bendahara"><i class="fa fa-sticky-note-o fcgreen mr-2"></i> Tambahkan Catatan Bendahara</a>
																									<?php
																								}
																							}
																							?>
																							<?php
																							if ($akses_manage == true)
																							{
																								?>
																								<a class="dropdown-item hr-dash fs14 fw200 ubah-pengajuan-spj" id="<?=$sk_master_id?>:<?=$row->sk_master_detail_id?>:<?=$spj_sk_id?>:<?=$row->id?>" title="Ubah Pengajuan SPJ"><i class="fa fa-pencil fcblue mr-2"></i> Ubah Pengajuan SPJ</a>
																								<?php
																							}
																							?>
																							<?php
																							if ($akses_manage == true)
																							{
																								?>
																								<a class="dropdown-item hr-dash fs14 fw200 hapus-pengajuan-spj" id="<?=$row->id?>" title="Hapus Pengajuan SPJ"><i class="fas fa-trash-alt fcred mr-2"></i> Hapus Pengajuan SPJ</a>
																								<?php
																							}
																							?>
																						</div>
																					</button>
																				</div>
																			</td>
																			<?php
																		}
																	}
																	?>
																</tr>
																<tr>
																	<td class="hiddenRow" colspan="<?php if ($header->status == 2 || $header->status == 5) { echo '12'; } else if ($header->status == 7) { echo '11'; } else { echo '10'; } ?>">
																		<div class="accordian-body collapse" id="tr-<?=$sk_master_id?>-<?=$spj_sk_id?>-<?=$row->id?>" data-parent="#datatable">
																		</div>
																	</td>
																	<td class="dnone"></td>
																	<td class="dnone"></td>
																	<td class="dnone"></td>
																	<td class="dnone"></td>
																	<td class="dnone"></td>
																	<td class="dnone"></td>
																	<td class="dnone"></td>
																	<td class="dnone"></td>
																	<?php
																	if ($header->status == 2 || $header->status == 5 || $header->status == 7)
																	{
																		if ($akses_bendahara)
																		{
																			if ($header->status == 2 || $header->status == 7) 
																			{
																				?>
																				<td class="dnone"></td>
																				<?php
																			} 
																			else 
																			{
																				?>
																				<td class="dnone"></td>
																				<?php
																			}
																		}
																		else if ($akses_ppk) 
																		{
																			if ($header->status == 2 || $header->status == 7) 
																			{
																				?>
																				<td class="dnone"></td>
																				<?php
																			} 
																			else 
																			{
																				?>
																				<td class="dnone"></td>
																				<?php
																			}
																		}
																		else if ($header->status == 5 && $this->auth->role_id() == 5)
																		{
																			?>
																			<td class="dnone"></td>
																			<?php
																		}
																	}
																	?>
																	<td class="dnone"></td>
																</tr>
																<?php
															}
														}
														?>
													</tbody>
													<tfoot>
														<tr class="fw800" style="background: aliceblue;">
															<td colspan="6" align="center">Total</td>
															<td align="right"><?=rupiah2($tkotor)?></td>
															<td align="right"><?=rupiah2($tpph21)?></td>
															<td align="right"><?=rupiah2($tbersih)?></td>
															<?php
															if ($header->status == 2 || $header->status == 5 || $header->status == 7)
															{
																if ($header->status == 2 || $header->status == 7)
																{
																	if ($akses_ppk)
																	{
																		?>
																		<td>&nbsp;</td>
																		<?php
																	}
																}
																else
																{
																	if ($akses_bendahara || $this->auth->role_id() == 5 || $this->auth->role_id() == 14)
																	{
																		?>
																		<td>&nbsp;</td>
																		<?php
																	}
																}
															}
															?>
															<?php
															if ($lock == false)
															{
																?>
																<td>&nbsp;</td>
																<?php
															}
															?>
														</tr>
													</tfoot>
												</table>
											</div>
											<div class="tab-pane fade" id="spdwaiting" role="tabpanel" aria-labelledby="spdwaiting-tab" style="overflow:auto;">
												<table class="table table-sm table-bordered table-hover mt-2 mb-0" id="datatable2" width="100%">
													<thead>
														<tr style="background: aliceblue;">
															<td align="center" colspan="2">No.</td>
															<td align="center">Nama</td>
															<td align="center">NIP</td>
															<td align="center">NPWP</td>
															<td align="center">Jabatan</td>
															<td align="center">Golongan</td>
															<td align="center">Satuan Kerja/Instansi</td>
															<?php
															if ($this->auth->role_id() != 20) 
															{
																if ($header->status == 0 || $header->status == 4 || $header->status == 2 && $akses_ppk || $header->status == 7 && $akses_ppk)
																{
																	?>
																	<td align="center" width="1%"></td>
																	<?php
																}
															}
															?>
														</tr>
													</thead>
													<tbody>
														<?php
														$no = 1;
														foreach ($detail_pelaksana_waiting as $row) {
															?>
															<tr>
																<td align="center" width="1%"><?=$no++?></td>
																<td align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
																<td><?=$row->pegawai_nama?></td>
																<td><?php if (trim($row->pegawai_nip) != '') { echo $row->pegawai_nip; } else { echo "-"; }?></td>
																<td><?php if (trim($row->pegawai_npwp) != '') { echo $row->pegawai_npwp; } else { echo "-"; }?></td>
																<td><?=$row->sk_jabatan_nama?></td>
																<td align="center"><?php if (trim($row->pegawai_golongan) != '') { echo $row->pegawai_golongan; } else { echo "-"; }?></td>
																<td><?=$row->pegawai_instansi?></td>
																<?php
																if ($this->auth->role_id() != 20) {
																	if ($header->status == 0 || $header->status == 4 || $header->status == 2 && $akses_ppk || $header->status == 7 && $akses_ppk) {
                                                                        ?>
                                                                        <td align="center" width="1%">
                                                                            <a class="btn btn-sm btn-primary action-add-pengajuan text-white" id="<?=$sk_master_id?>:<?=$row->id?>:<?=$spj_sk_id?>:0" title="Tambah Pengajuan SPJ"><i class="fa fa-plus-circle"></i></a>
                                                                        </td>
                                                                        <?php
																	}
																}
																?>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="row">
					<div class="col-sm-12">
						<span class="fw800 fs14"><i class="fa fa-location-arrow fcgreen mr-1 fs12"></i> Status SPJ</span>
						<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
							<span class="fw800" style="color: <?=$status_color?>;font-family: 'Source Sans Pro';text-align: -webkit-center;;font-size: 20px;"><?=$status?></span>
						</div>
					</div>
					<?php
					if ($header->status == 2 || $header->status == 7)
					{
						?>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-dot-circle fcgreen mr-1 fs12"></i> Status Verifikasi</span>
							<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
								<?=$status_verifikasi?>
							</div>
						</div>
						<?php
					}
					?>

					<div class="col-sm-12">
						<div class="row">
							<input type="hidden" name="spj_sk_id" value="<?=$spj_sk_id?>">
							<?php
							if ($this->auth->role_id() != 20) {
								if ($header->status == 0 || $header->status == 4) {
									?>
									<div class="col-sm-12">
										<div class="mb-2 fs14 p-2" style="display: flex;border: 1px dashed green;border-radius: 5px;">
											<input type="checkbox" name="setuju" value="1" class="form-control mr-2" required style="width: 25px;cursor: pointer;margin-top: -7px;"> Saya telah mengisi data tersebut dengan benar dan sesuai dengan kondisi riil.
										</div>
									</div>
									<div class="col-sm-6">
										<!-- <button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-success btn-block alert-success mb-2 fw800" type="submit" value="kirim" name="kirim" <?php if ($detail_pelaksana_ttd || !$detail_laporan) { echo "disabled"; } ?>>Kirim & Ajukan</button> -->
										<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-success btn-block alert-success mb-2 fw800" type="submit" value="kirim" name="kirim" <?php if ($detail_pelaksana_ttd) { echo "disabled"; } ?>>Kirim & Ajukan</button>
									</div>
									<div class="col-sm-6">
										<a href="<?=site_url()?>espj/transaksi/pengajuan" class="btn btn-sm btn-danger btn-block mb-2 fw800">Batal</a>
									</div>
									<?php
								} else if ($header->status == 1) {
									if ($akses_ppk) {
										?>
										<div class="col-sm-6">
											<button onclick="return confirm('Apakah anda yakin akan menerima pengajuan ini?');" class="btn btn-sm btn-primary btn-block alert-primary mb-2 fw800" type="submit" value="terima" name="terima">Terima</button>
										</div>
										<div class="col-sm-6">
											<button class="btn btn-sm btn-danger btn-block mb-2 fw800" type="button" data-toggle="modal" data-target="#modal-tolak">Kembalikan</button>
										</div>
										<?php
									}
								} else if ($header->status == 2 || $header->status == 7) {
									if ($akses_ppk) {
										if ($this->auth->role_id() == 13 || $this->auth->role_id() == 1 || $this->auth->user_id() == 156) {
											?>
											<!-- <div class="col-sm-12">
												<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 mt-2 fw800" type="submit" value="verifikasi" name="verifikasi">Simpan Verifikasi</button>
											</div> -->
											<?php
											if (!$verifikasi_pending) {
												?>
												<div class="col-sm-12">
													<button onclick="return confirm('Apakah anda yakin akan memproses pembayaran?');" class="btn btn-sm btn-success btn-block alert-success mb-2 mt-2 fw800" type="submit" value="kirim_verifikasi" name="kirim_verifikasi" <?php if ($detail_pelaksana_ttd) { echo "disabled"; } ?>>Proses Pembayaran Ke Bendahara</button>
												</div>
												<?php
											}
											?>
											<div class="col-sm-12">
												<button class="btn btn-sm btn-danger btn-block mb-2 mt-2 fw800" type="button" data-toggle="modal" data-target="#modal-tolak">Kembalikan</button>
											</div>
											<?php
										}
									}
								} else if ($header->status == 3) {
									if ($akses_bendahara) {
										?>
										<div class="col-sm-12">
											<button onclick="return confirm('Apakah anda yakin akan memproses pembayaran pengajuan ini?');" class="btn btn-sm btn-primary btn-block alert-primary mb-2 fw800" type="submit" value="proses_pembayaran" name="proses_pembayaran">Proses Pembayaran</button>
										</div>
										<?php
									}
								} else if ($header->status == 5) {
									if ($akses_bendahara) {
										?>
										<!-- <div class="col-sm-12">
											<button class="btn btn-sm btn-default btn-block fw800 export-cms-bri" type="button"><i class="fa fa-file-excel-o mr-1"></i>Export Bahan CMS BRI</button>
										</div> -->
										<div class="col-sm-12">
											<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 fw800" type="submit" value="simpan_pembayaran" name="simpan_pembayaran">Simpan Perubahan</button>
										</div>
										<div class="col-sm-12">
											<button onclick="return confirm('Apakah semua SPJ telah dibayar?');" class="btn btn-sm btn-success btn-block alert-success mb-2 fw800" type="submit" value="pembayaran" name="pembayaran">Selesaikan Pembayaran</button>
										</div>
										<div class="col-sm-12">
											<button class="btn btn-sm btn-danger btn-block mb-2 fw800" type="button" data-toggle="modal" data-target="#modal-tolak-bendahara">Kembalikan Ke PPK</button>
										</div>
										<?php
									} else if ($this->auth->role_id() == 5 || $this->auth->role_id() == 14) {
										?>
										<div class="col-sm-12">
											<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 mt-2 fw800" type="submit" value="simpan_pembayaran" name="simpan_pembayaran">Simpan Perubahan</button>
										</div>
										<?php
									}
								} else if ($header->status == 6) {
									if ($akses_bendahara) {
										?>
										<div class="col-sm-12">
											<button onclick="return confirm('Apakah anda yakin akan membuka kembali proses pembayaran?')" class="btn btn-sm btn-danger btn-block mb-2 fw800" type="submit" value="buka_pembayaran" name="buka_pembayaran"><i class="fa fa-ban mr-1"></i>Buka Kembali Pembayaran</button>
										</div>
										<?php
									}
								}
							}
							?>
						</div>
					</div>
					
					<?php
					if ($master) {
						?>
						<div class="col-sm-12 mb-1">
							<span class="fw800 fs14"><i class="fa fa-file-o fcgreen mr-1 fs12"></i> Informasi Surat Keputusan</span>
						</div>
						<div class="col-sm-12">
							<table class="table table-sm table-bordered fs14 mb-2">
								<tr>
									<td width="30%">Nomor SK</td>
									<td width="1%">:</td>
									<td><?=$master->nomor?></td>
								</tr>
								<tr>
									<td width="30%">Jenis SK</td>
									<td width="1%">:</td>
									<td><?=$master->jenis_sk?></td>
								</tr>
								<tr>
									<td>Uraian</td>
									<td>:</td>
									<td><?=$master->uraian?></td>
								</tr>
								<tr>
									<td>Tanggal SK</td>
									<td>:</td>
									<td><?=tanggal2($master->tanggal)?></td>
								</tr>
								<tr>
									<td>Tahun SK</td>
									<td>:</td>
									<td><?=$master->periode_tahun?></td>
								</tr>
								<tr>
									<td>Periode SK</td>
									<td>:</td>
									<td><?=getRangeBulanTahun($master->periode_awal, $master->periode_akhir);?> (<?=$master->periode_bulan?> Bulan)</td>
								</tr>
								<tr>
									<td align="center" colspan="3">Lampiran SK</td>
								</tr>
								<tr>
									<td colspan="3">
										<?php
										if ($master->file_pendukung != '') {
											?>
											<ul class="products-list ul-attachment mb-0">
												<li class="item item-attachment fs14">
													<div class="product-img item-attachment-label"><?=strtoupper(strtolower('PDF'))?></div>
													<div class="product-info item-attachment-info" id="product-info">
														<a href="<?=base_url().'uploads/lampiran/espj/'.$master->file_pendukung?>" target="_blank" class="product-title"><?=$master->file_pendukung?></a>
													</div>
												</li>
											</ul>
											<?php
										} else {
											?>
											<h6 class="ffRoboto text-center bg-empty fs14 py-2 mb-0"><i class="fa fa-warning mr-2"></i>Belum ada lampiran SK</h6>
											<?php
										}
										?>
									</td>
								</tr>
							</table>
						</div>
						<?php
					}
					?>

					<?php
					if ($this->auth->role_id() == 20) 
					{
						if ($lampiran_spby)
						{
							?>
							<div class="col-sm-12">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Lampiran SPBy</span>
								<table class="table table-sm table-bordered fs14 mb-0">
									<?php
									foreach ($lampiran_spby as $row_spby)
									{
										?>
										<tr>
											<td>
												<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_spby->file_pendukung?>" target="_blank" style="overflow-wrap: anywhere;">
													<?php if ($row_spby->nomor != '') { echo $row_spby->nomor; } else { echo $row_spby->file_pendukung; } ?>
													<?php
													if (trim($row_spby->keterangan) != '')
													{
														echo '<span class="fcgrey">(<i>'.$row_spby->keterangan.'</i>)</span>';
													}
													?>
												</a>
											</td>
										</tr>
										<?php
									}
									?>
								</table>
							</div>
							<?php
						}
					}
					else
					{
						if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
						{
							?>
							<div class="col-sm-12">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Surat Perintah Bayar (SPBy)</span>
								<div id="spby-content"></div>
								<button type="button" class="btn btn-default btn-sm btn-block mt-2 manage-spby">Kelola SPBy</button>
							</div>
							<div class="col-sm-12 mt-2">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Surat Perintah Pencairan Dana (SP2D)</span>
								<div id="sp2d-content"></div>
								<button type="button" class="btn btn-default btn-sm btn-block mt-2 manage-sp2d">Kelola SP2D</button>
							</div>
							<div class="col-sm-12 mt-2">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Surat Permintaan Pembayaran (SPP)</span>
								<div id="spp-content"></div>
								<button type="button" class="btn btn-default btn-sm btn-block mt-2 manage-spp">Kelola SPP</button>
							</div>
							<div class="col-sm-12 mt-2">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Surat Perintah Membayar (SPM)</span>
								<div id="spm-content"></div>
								<button type="button" class="btn btn-default btn-sm btn-block mt-2 manage-spm">Kelola SPM</button>
							</div>
							<?php
						}
					}
					?>
					<div class="col-sm-12 mt-2">
						<span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
						<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;display: flow-root;">
							<span class="fcgrey fs14 float-left">Total Kotor</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($tkotor)?></span>
							<br>
							<span class="fcgrey fs14 float-left">Total PPh 21</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($tpph21)?></span>
						</div>
						<div class="card p-2 mb-2" style="border: 1px dashed green;background: aliceblue;box-shadow: none;">
							<span class="fcgreen" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b class="float-right"><?=rupiah2($tbersih)?></b></span>
						</div>
					</div>
					
					<div class="col-sm-12">
						<span class="fw800 fs14"><i class="fa fa-bullseye fcgreen mr-1 fs12"></i> Status Laporan</span>
						<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
							<span class="fw800" style="color: <?=$status_laporan_color?>;font-family: 'Source Sans Pro';text-align-last: center;font-size: 20px;"><?=$status_laporan?></span>
						</div>
						<?php
						if ($detail_laporan) {
							echo '<ul class="products-list ul-attachment">';
							foreach ($detail_laporan as $row) {
								?>
								<li class="item item-attachment fs14">
									<div class="product-img item-attachment-label"><?=strtoupper(strtolower($row->file_tipe))?></div>
									<div class="product-info item-attachment-info" id="product-info">
										<a href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
										<br>
										<span class="item-attachment-time">
											<?=$row->kategori?>
											<?php
											if ($header->status == 0 || $header->status == 4) {
												?>
												<a href="<?=site_url().'espj/transaksi/pengajuan_sk_hapus_bukti/'.base64_encode($spj_sk_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
												<?php
											}
											?>
										</span>
									</div>
								</li>
								<?php
							}
							echo '</ul>';
						}
						?>
						<?php
						if ($this->auth->role_id() != 20) {
							?>
							<div class="row mb-2">
								<div class="col-sm-12">
									<button type="button" class="btn btn-default btn-sm btn-block bukti-keuangan" id="LAPORAN"><i class="fa fa-upload mr-2"></i>Upload Laporan</button>
								</div>
							</div>
							<?php
						}
						?>
					</div>

					<div class="col-sm-12">
						<span class="fw800 fs14"><i class="fa fa-file-alt fcgreen mr-1 fs12"></i> Bukti Dukung Pembayaran</span>
						<?php
						if ($lampiran_pembayaran || $lampiran_kuitansi || $lampiran_pajak) {
							echo '<ul class="products-list ul-attachment">';
							foreach ($lampiran_pembayaran as $row) {
								?>
								<li class="item item-attachment fs14">
									<div class="product-img item-attachment-label"><?=strtoupper(strtolower($row->file_tipe))?></div>
									<div class="product-info item-attachment-info" id="product-info">
										<a href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
										<br>
										<span class="item-attachment-time">
											<?=$row->kategori?>
											<?php
											if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
												?>
												<a href="<?=site_url().'espj/transaksi/pengajuan_sk_hapus_bukti/'.base64_encode($spj_sk_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
												<?php
											}
											?>
										</span>
									</div>
								</li>
								<?php
							}
							foreach ($lampiran_kuitansi as $row) {
								?>
								<li class="item item-attachment fs14">
									<div class="product-img item-attachment-label"><?=strtoupper(strtolower($row->file_tipe))?></div>
									<div class="product-info item-attachment-info" id="product-info">
										<a href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
										<br>
										<span class="item-attachment-time">
											<?=$row->kategori?>
											<?php
											if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
												?>
												<a href="<?=site_url().'espj/transaksi/pengajuan_sk_hapus_bukti/'.base64_encode($spj_sk_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
												<?php
											}
											?>
										</span>
									</div>
								</li>
								<?php
							}
							foreach ($lampiran_pajak as $row) {
								?>
								<li class="item item-attachment fs14">
									<div class="product-img item-attachment-label"><?=strtoupper(strtolower($row->file_tipe))?></div>
									<div class="product-info item-attachment-info" id="product-info">
										<a href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
										<br>
										<span class="item-attachment-time">
											<?=$row->kategori?>
											<?php
											if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
												?>
												<a href="<?=site_url().'espj/transaksi/pengajuan_sk_hapus_bukti/'.base64_encode($spj_sk_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
												<?php
											}
											?>
										</span>
									</div>
								</li>
								<?php
							}
							echo '</ul>';
						} else {
							?>
							<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2 border mb-2"><i class="fa fa-warning mr-2"></i>Belum ada lampiran</h6>
							<?php
						}
						?>
						<?php
						if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
							?>
							<div class="row mb-2">
								<div class="col-sm-4">
									<button type="button" class="btn btn-info btn-sm bukti-keuangan" id="PEMBAYARAN SK"><i class="fa fa-upload"></i><br>Upload Bukti Pembayaran</button>
								</div>
								<div class="col-sm-4">
									<button type="button" class="btn btn-info btn-sm bukti-keuangan" id="KUITANSI SK"><i class="fa fa-upload"></i><br>Upload Bukti Kuitansi</button>
								</div>
								<div class="col-sm-4">
									<button type="button" class="btn btn-info btn-sm bukti-keuangan" id="BUKTI PAJAK"><i class="fa fa-upload"></i><br>Upload Bukti Potong Pajak</button>
								</div>
							</div>
							<?php
						}
						?>
					</div>
					<?php echo form_close() ?>
					<div class="col-sm-12">
						<span class="fw800 fs14"><i class="fas fa-history fcgreen mr-1 fs12"></i> Histori Pengajuan SPJ</span>
						<div class="card p-0 mt-1 border shadow-none" style="max-height: 400px;overflow: auto;">
							<div class="container fs14 pd0">
								<?php
								if ($histori)
								{
									?>
									<div class="timeline">
										<?php
										foreach ($histori as $row_histori)
										{
											$exNama     = explode(' ', $row_histori->created_nama);
											$nama_awal  = $exNama[0];
											$nama_akhir = substr($exNama[1], 0, 1).''.substr($exNama[2], 0, 1).''.substr($exNama[3], 0, 1);
											?>
											<div class="entry">
												<div class="title mt-2">
													<h3 class="fcorange fw200"><i class="fa fa-clock mr-1"></i><?=tanggal($row_histori->created_on) ?> - <?=date('H:i', strtotime($row_histori->created_on))?></h3>
													<p class="fcgreen" title="<?=$row_histori->created_nama?>"><i class="ion-android-contact mr-1"></i><?=$nama_awal.' '.$nama_akhir?></p>
												</div>
												<div class="body mt-2">
													<p class="fcgrey" style="font-weight:200;"><?=$row_histori->keterangan?> <?php if($row_histori->catatan != '') { echo '<span class="fcorange">('.$row_histori->catatan.')</span>'; } ?></p>
												</div>
											</div>
											<?php
										}
										?>
									</div>
									<?php
								}
								else
								{
									?>
									<center>
										<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> Histori pengajuan belum tersedia</h6>
									</center>
									<?php
								}
								?>
							</div>
						</div>
					</div>

					<div class="col-sm-12">
						<div class="card shadow-none border direct-chat direct-chat-primary">
							<div class="card-header ui-sortable-handle py-2">
								<h3 class="card-title fs14 mt-1"><img id="loading-komentar" src="<?php echo base_url(); ?>loading.gif" style="display: none;"> List Komentar</h3>
								<div class="card-tools">
									<span data-toggle="tooltip" class="badge badge-primary" id="jumlah-komentar">0</span>
									<button type="button" class="btn btn-tool" data-card-widget="collapse">
										<i class="fas fa-minus"></i>
									</button>
									<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
									</button>
								</div>
							</div>
							<div class="card-body fs14">
								<div class="direct-chat-messages" id="content-komentar"></div>
							</div>
							<?php
							if ($this->auth->role_id() != 20) 
							{
								?>
								<div class="card-footer">
									<div class="input-group">
										<input type="text" id="message" name="message" placeholder="Masukan komentar anda disini ..." class="form-control form-control-sm">
										<span class="input-group-append">
											<button type="button" id="kirim-komentar" class="btn btn-sm btn-primary">Kirim</button>
										</span>
									</div>
								</div>
								<?php
							}
							?>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
</section>
<div class="modal fade" id="modal-tolak">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16">Alasan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control form-control-sm" name="catatan" rows="3" placeholder="Kosongkan jika tidak ada alasan penolakan..."></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="spj_sk_id" value="<?=$spj_sk_id?>">
				<button onclick="return confirm('Apakah anda yakin akan mengembalikan pengajuan ini?');" class="btn btn-sm btn-danger mb-2 fw800" type="submit" value="tolak" name="tolak" style="width: 100%;">Kembalikan</button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div>
<div class="modal fade" id="modal-tolak-bendahara">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16">Alasan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control form-control-sm" name="catatan" rows="3" placeholder="Kosongkan jika tidak ada alasan penolakan..."></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="spj_sk_id" value="<?=$spj_sk_id?>">
				<button onclick="return confirm('Apakah anda yakin akan mengembalikan pengajuan ini?');" class="btn btn-sm btn-danger mb-0 fw800" type="submit" value="tolak" name="tolak_bendahara" style="width: 100%;">Kembalikan</button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div>
<div id="activator"></div>
<script type="text/javascript">
	function loadPlaceholderKomponen(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-0 m-0 p-0" style="padding: 10px;">';
		loading += '<div class="ph-col-12 px-0 mb-0 mt-2">';
		loading += '<div class="ph-picture mb-0"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 px-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 px-0 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 px-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 px-0 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 px-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 px-0 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 px-0 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 px-0 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	function loadOption(id, kategori) {
		var tahun 			 = '<?=$header->tahun_anggaran?>';
		var kode_sts_history = $('#kode_sts_history_'+id).val();
		var kode_kegiatan    = $('#kode_kegiatan_'+id).val();
		var kode_output      = $('#kode_output_'+id).val().split('.')[1];
		var kode_suboutput   = $('#kode_suboutput_'+id).val().split('.')[2];
		var kode_komponen    = $('#kode_komponen_'+id).val().split('.')[3];
		var kode_subkomponen = $('#kode_subkomponen_'+id).val().split('.')[4];
		var kode_akun        = $('#kode_akun_'+id).val().split('.')[5];
		var kode_item        = $('#kode_item_'+id).val().split('.')[6];
		var selected 		 = '';

		if (kategori == 'kegiatan') {
			var kode_kegiatan    = $('#kode_kegiatan_'+id).val();
		} else if (kategori == 'output') {
			var kode_kegiatan    = $('#kode_output_'+id).val().split('.')[0];
			var kode_output      = $('#kode_output_'+id).val().split('.')[1];
		} else if (kategori == 'suboutput') {
			var kode_kegiatan    = $('#kode_suboutput_'+id).val().split('.')[0];
			var kode_output      = $('#kode_suboutput_'+id).val().split('.')[1];
			var kode_suboutput   = $('#kode_suboutput_'+id).val().split('.')[2];
		} else if (kategori == 'komponen') {
			var kode_kegiatan    = $('#kode_komponen_'+id).val().split('.')[0];
			var kode_output      = $('#kode_komponen_'+id).val().split('.')[1];
			var kode_suboutput   = $('#kode_komponen_'+id).val().split('.')[2];
			var kode_komponen    = $('#kode_komponen_'+id).val().split('.')[3];
		} else if (kategori == 'subkomponen') {
			var kode_kegiatan    = $('#kode_subkomponen_'+id).val().split('.')[0];
			var kode_output      = $('#kode_subkomponen_'+id).val().split('.')[1];
			var kode_suboutput   = $('#kode_subkomponen_'+id).val().split('.')[2];
			var kode_komponen    = $('#kode_subkomponen_'+id).val().split('.')[3];
			var kode_subkomponen = $('#kode_subkomponen_'+id).val().split('.')[4];
		} else if (kategori == 'akun') {
			var kode_kegiatan    = $('#kode_akun_'+id).val().split('.')[0];
			var kode_output      = $('#kode_akun_'+id).val().split('.')[1];
			var kode_suboutput   = $('#kode_akun_'+id).val().split('.')[2];
			var kode_komponen    = $('#kode_akun_'+id).val().split('.')[3];
			var kode_subkomponen = $('#kode_akun_'+id).val().split('.')[4];
			var kode_akun 		 = $('#kode_akun_'+id).val().split('.')[5];
		} else if (kategori == 'item') {
			var kode_kegiatan    = $('#kode_item_'+id).val().split('.')[0];
			var kode_output      = $('#kode_item_'+id).val().split('.')[1];
			var kode_suboutput   = $('#kode_item_'+id).val().split('.')[2];
			var kode_komponen    = $('#kode_item_'+id).val().split('.')[3];
			var kode_subkomponen = $('#kode_item_'+id).val().split('.')[4];
			var kode_akun 		 = $('#kode_item_'+id).val().split('.')[5];
			var kode_item 		 = $('#kode_item_'+id).val().split('.')[5];
		}

		if (kode_kegiatan == null) { kode_kegiatan = 'ALL'; }
		if (kode_output == null) { kode_output = 'ALL'; }
		if (kode_suboutput == null) { kode_suboutput = 'ALL'; }
		if (kode_komponen == null) { kode_komponen = 'ALL'; }
		if (kode_subkomponen == null) { kode_subkomponen = 'ALL'; }
		if (kode_akun == null) { kode_akun = 'ALL'; }
		if (kode_item == null) { kode_item = 'ALL'; }

		if (kategori == 'kegiatan') {
			var html = '<option value="">Pilih KRO</option>';
		} else if (kategori == 'output') {
			var html = '<option value="">Pilih RO</option>';
		} else if (kategori == 'suboutput') {
			var html = '<option value="">Pilih Komponen</option>';
		} else if (kategori == 'komponen') {
			var html = '<option value="">Pilih Sub Komponen</option>';
		} else if (kategori == 'subkomponen') {
			var html = '<option value="">Pilih Akun</option>';
		} else if (kategori == 'akun') {
			var html = '<option value="">Pilih Detail</option>';
		}

		if (kategori == 'subkomponen' || kategori == 'akun' || kategori == 'item') {
			$.ajax({
				type: "POST",
				url: "<?=site_url()?>espj/transaksi/get_uraian_anggaran",
				dataType: "json",
				data: {
					tahun: tahun,
					kode_sts_history: kode_sts_history,
					kode_kegiatan: kode_kegiatan,
					kode_output: kode_output,
					kode_suboutput: kode_suboutput,
					kode_komponen: kode_komponen,
					kode_subkomponen: kode_subkomponen,
					kode_akun: kode_akun,
					kode_item: kode_item,
					kategori: kategori,
				},
				success: function(json){		
					$.each(json, function(i, value) {
						if (kategori == 'kegiatan') {
							if (kode_kegiatan+'.'+kode_output == value.kode_kegiatan+'.'+value.kode_output) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'">'+value.kode_kegiatan+'.'+value.kode_output+' - '+value.uraian_output+'</option>';
							$('#kode_output_'+id).html(html);
						} else if (kategori == 'output') {
							if (kode_kegiatan+'.'+kode_output+'.'+kode_suboutput == value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'">'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+' - '+value.uraian_suboutput+'</option>';
							$('#kode_suboutput_'+id).html(html);
						} else if (kategori == 'suboutput') {
							if (kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen == value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'">'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+' - '+value.uraian_komponen+'</option>';
							$('#kode_komponen_'+id).html(html);
						} else if (kategori == 'komponen') {
							if (kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen == value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+'">'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+' - '+value.uraian_subkomponen+'</option>';
							$('#kode_subkomponen_'+id).html(html);
						} else if (kategori == 'subkomponen') {
							if (kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen+'.'+kode_akun == value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+'.'+value.kode_akun) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+'.'+value.kode_akun+'">'+value.kode_akun+' - '+value.uraian_akun+'</option>';
							$('#kode_akun_'+id).html(html);
						} else if (kategori == 'akun') {
							if (kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen+'.'+kode_akun+'.'+kode_item == value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+'.'+value.kode_akun+'.'+value.kode_item) { var selected = 'selected'; }
							html +='<option '+selected+' value="'+value.kode_kegiatan+'.'+value.kode_output+'.'+value.kode_suboutput+'.'+value.kode_komponen+'.'+value.kode_subkomponen+'.'+value.kode_akun+'.'+value.kode_item+'">'+value.kode_item+' - '+value.uraian_item+'</option>';
							$('#kode_item_'+id).html(html);
						}
					});
				},
			});
		}

		if (kategori == 'kegiatan') {
		} else if (kategori == 'output') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
		} else if (kategori == 'suboutput') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
			$('#kode_output_'+id).val(kode_kegiatan+'.'+kode_output).trigger('change');
		} else if (kategori == 'komponen') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
			$('#kode_output_'+id).val(kode_kegiatan+'.'+kode_output).trigger('change');
			$('#kode_suboutput_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput).trigger('change');
		} else if (kategori == 'subkomponen') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
			$('#kode_output_'+id).val(kode_kegiatan+'.'+kode_output).trigger('change');
			$('#kode_suboutput_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput).trigger('change');
			$('#kode_komponen_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen).trigger('change');
		} else if (kategori == 'akun') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
			$('#kode_output_'+id).val(kode_kegiatan+'.'+kode_output).trigger('change');
			$('#kode_suboutput_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput).trigger('change');
			$('#kode_komponen_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen).trigger('change');
			$('#kode_subkomponen_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen).trigger('change');
		} else if (kategori == 'item') {
			$('#kode_kegiatan_'+id).val(kode_kegiatan).trigger('change');
			$('#kode_output_'+id).val(kode_kegiatan+'.'+kode_output).trigger('change');
			$('#kode_suboutput_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput).trigger('change');
			$('#kode_komponen_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen).trigger('change');
			$('#kode_subkomponen_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen).trigger('change');
			$('#kode_akun_'+id).val(kode_kegiatan+'.'+kode_output+'.'+kode_suboutput+'.'+kode_komponen+'.'+kode_subkomponen+'.'+kode_akun).trigger('change');
		}
	}

    function loadFormPeserta(sk_master_id, sk_master_detail_id, spj_sk_id, spj_sk_detail_id) {
		$.ajax({
			type: "POST",
			url: '<?php echo site_url();?>espj/transaksi/pengajuan_sk_peserta',
			dataType: 'html',
			data: {
				sk_master_id: sk_master_id,
				sk_master_detail_id: sk_master_detail_id,
				spj_sk_id: spj_sk_id,
				spj_sk_detail_id: spj_sk_detail_id,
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
			success: function (data) {
				setTimeout(function(){
					$.unblockUI();
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	function loadFormShareWhatsApp(sk_master_id, spj_sk_id) {
		$.ajax({
			type: "POST",
			url: '<?php echo site_url();?>espj/transaksi/pengajuan_sk_share_wa',
			dataType: 'html',
			data: {
				sk_master_id: sk_master_id,
				spj_sk_id: spj_sk_id,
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
			success: function (data) {
				setTimeout(function(){
					$.unblockUI();
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	function setTimerShareWhatsApp() {
		$('#timer-whatsapp').show();
		$('.share-whatsapp').attr('disabled','disabled');
        var display = document.querySelector('#timer-whatsapp');
		var timer   = 60, seconds;
		var intervalId;
		intervalId  = setInterval(function () {
			seconds = parseInt(timer % 60, 10);
			seconds = seconds < 10 ? "[0" + seconds +"]" : "["+seconds+"]";
			display.textContent = seconds;
			if (--timer < 0) {
				clearInterval(intervalId);
				$('.share-whatsapp').prop('disabled', false);
				$('#timer-whatsapp').hide();
			}
		}, 1000);
	}

	function loadSPBy(kategori, kode) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_spby/'+btoa(kategori)+'/'+btoa(kode),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('spby-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#spby-content').html(result);
				}, 200);
			},
		});
	}

	function loadSP2D(kategori, kode) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_sp2d/'+btoa(kategori)+'/'+btoa(kode),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('sp2d-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#sp2d-content').html(result);
				}, 200);
			},
		});
	}

	function loadSPP(kategori, kode) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_spp/'+btoa(kategori)+'/'+btoa(kode),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('spp-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#spp-content').html(result);
				}, 200);
			},
		});
	}

	function loadSPM(kategori, kode) {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/list_spm/'+btoa(kategori)+'/'+btoa(kode),
			dataType: 'html',
			beforeSend: function() {
				loadPlaceholderKomponen('spm-content');
			},
			success: function(result) {
				setTimeout(function() {
					$('#spm-content').html(result);
				}, 200);
			},
		});
	}

	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.nilai-realisasi').setMask();

		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging": false,
			"aaSorting": [],
			"ordering": false,
			"info":     false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

		$("#datatable2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"pageLength": 100,
			"aaSorting": [],
			"ordering": false,
			"info":     false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

		$("#datatable3").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"pageLength": 100,
			"aaSorting": [],
			"ordering": false,
			"info":     false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

		$("#datatable4").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": false,
			"pageLength": 100,
			"aaSorting": [],
			"ordering": false,
			"info":     false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

		// SPBY
		loadSPBy('SURAT KEPUTUSAN', '<?=$spj_sk_id?>');

		// SP2D
		loadSP2D('SURAT KEPUTUSAN', '<?=$spj_sk_id?>');

		// SPP
		loadSPP('SURAT KEPUTUSAN', '<?=$spj_sk_id?>');

		// SPM
		loadSPM('SURAT KEPUTUSAN', '<?=$spj_sk_id?>');


		// SHARE REMINDER WHATSAPP
		$('.share-whatsapp').on('click', function() {
			var sk_master_id = '<?=$sk_master_id?>';
			var spj_sk_id    = '<?=$spj_sk_id?>';
			loadFormShareWhatsApp(sk_master_id, spj_sk_id);
		});

        // MANAGE PESERTA
        $('.action-add-pengajuan').on('click', function() {
			var sk_master_id        = $(this).attr('id').split(':')[0];
			var sk_master_detail_id = $(this).attr('id').split(':')[1];
			var spj_sk_id           = $(this).attr('id').split(':')[2];
			var spj_sk_detail_id    = $(this).attr('id').split(':')[3];
            loadFormPeserta(sk_master_id, sk_master_detail_id, spj_sk_id, spj_sk_detail_id);
		});

		$('.ubah-pengajuan-spj').on('click', function() {
			var sk_master_id        = $(this).attr('id').split(':')[0];
			var sk_master_detail_id = $(this).attr('id').split(':')[1];
			var spj_sk_id           = $(this).attr('id').split(':')[2];
			var spj_sk_detail_id    = $(this).attr('id').split(':')[3];
            loadFormPeserta(sk_master_id, sk_master_detail_id, spj_sk_id, spj_sk_detail_id);
		});

		// MANAGE MATA ANGGARAN
		$('body').on('click', '.add-anggaran', function() {
			var bcount_anggaran = Math.floor(Math.random() * 500) + 1;
			$('#space-mak').append("<div class='card p-2 mt-2 mb-0 shadow-none border'><input type='hidden' name='kode_sts_history[]' id='kode_sts_history_"+bcount_anggaran+"' value='<?=$status_history->kode_sts_history?>'><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_kegiatan[]', $list_kegiatan, '', '', "class='kode_kegiatan form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_output[]', $list_output, '', '', "class='kode_output form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_suboutput[]', $list_suboutput, '', '', "class='kode_suboutput form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_komponen[]', $list_komponen, '', '', "class='kode_komponen form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_subkomponen[]', $list_subkomponen, '', '', "class='kode_subkomponen form-control form-control-sm select3' required")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_akun[]', $list_akuns, '', '', "class='kode_akun form-control form-control-sm select3' required")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_item[]', $list_item, '', '', "class='kode_item form-control form-control-sm select3' required")) ?></div><div class='form-group row mb-0'><label class='col-sm-4 mt-1 fs14'>Nilai Realisasi</label><div class='col-sm-6'><input type='text' alt='integer' name='nilai[]' class='form-control form-control-sm text-right nilai-realisasi' value='0' placeholder='Nilai Realisasi' required/></div><div class='col-sm-2'><button type='button' class='btn btn-sm btn-block btn-danger remove-anggaran' title='Hapus Pemetaan Anggaran'><i class='fa fa-trash'></i></button></div></div>");
			
			$('#space-mak .card:last').find('.kode_kegiatan').attr('id', 'kode_kegiatan_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_output').attr('id', 'kode_output_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_suboutput').attr('id', 'kode_suboutput_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_komponen').attr('id', 'kode_komponen_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_subkomponen').attr('id', 'kode_subkomponen_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_akun').attr('id', 'kode_akun_' + bcount_anggaran);
			$('#space-mak .card:last').find('.kode_item').attr('id', 'kode_item_' + bcount_anggaran);
			$('.select3').select2();
			$('.nilai-realisasi').setMask();
		});

		$("#space-mak").delegate(".remove-anggaran", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest(".card");
			if ($('#space-mak .card').length > 1) {
				var setuju = confirm('Anda Yakin Menghapus Data?');
				if (setuju == true) {
					trdel.closest(".card").remove();
				}
			}
		});

		$("#form-mak").on("submit", function(e) {
			var form     = $('#form-mak')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>espj/transaksi/save_peta_anggaran';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-mak-loading').show(); 
					$('.form-mak-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							location.reload();
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-mak-loading').hide(); 
							$('.form-mak-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

		$('body').on('change', '.kode_kegiatan', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'kegiatan');
		});
		$('body').on('change', '.kode_output', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'output');
		});
		$('body').on('change', '.kode_suboutput', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'suboutput');
		});
		$('body').on('change', '.kode_komponen', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'komponen');
		});
		$('body').on('change', '.kode_subkomponen', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'subkomponen');
		});
		$('body').on('change', '.kode_akun', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'akun');
		});
		$('body').on('change', '.kode_item', function() {
			var id = $(this).attr('id').split('_')[2];
			loadOption(id, 'item');
		});
		// END MANAGE MATA ANGGARAN

		// OPEN RINCI KOMPONEN DETAIL
		$('body').on('click', '.open-detail', function() {
			var exId 			 = $(this).attr('aria-controls').split('-');
			var sk_master_id 	 = exId[1];
			var spj_sk_id 	     = exId[2];
			var spj_sk_detail_id = exId[3];
			var spj_content_id   = 'tr-'+sk_master_id+'-'+spj_sk_id+'-'+spj_sk_detail_id;
			$.ajax({
				url: '<?php echo site_url(); ?>espj/transaksi/pengajuan_sk_detail/'+btoa(sk_master_id)+'/'+btoa(spj_sk_id)+'/'+btoa(spj_sk_detail_id),
				dataType: 'html',
				beforeSend: function() {
					loadPlaceholderKomponen(spj_content_id);
				},
				success: function(result) {
					setTimeout(function() {
						$('#'+spj_content_id).html(result);
					}, 100);
				},
			});
		});

		// KOMENTAR
		$('body').on('click', '#kirim-komentar', function() {
			var spj_sk_id   = '<?=$spj_sk_id?>';
			var message     = $('#message').val();
			if (message.trim() == '')
			{
				$('#message').focus();
			}
			else
			{
				$.ajax({
					url: '<?php echo site_url(); ?>espj/transaksi/save_spj_sk_komentar',
					type: "POST",
					dataType: 'json',
					data: {"spj_sk_id" : spj_sk_id, "message" : message},
					success: function(data) {
						if (data.status == 'success')
						{
							loadKomentar();
							loadKomentarJumlah();
							$('#message').val('');
							$('#message').focus();
						}
						Toast.fire({
							icon: data.status,
							title: data.msg
						});
					}
				});
			}
		});

		// OPEN RINCIAN TANGGAL
		$('body').on('click', '.open-tanggal', function() {
			var spj_pelaksana_id = $(this).attr("id");
			$('#space-'+spj_pelaksana_id).show();
		});

		// SHOW DOUBLE PENUGASAN
		$('body').on('click', '.show-double', function() {
			var auditor_id  = $(this).attr("id");
			var internal_id = '<?=$internal_id?>';
			var start_date  = '<?=$detail->start_date?>';
			var end_date    = '<?=$detail->end_date?>';
			$.ajax({
				url: '<?php echo site_url(); ?>audit/manajemen/get_double_penugasan_sidebar/'+btoa(internal_id)+'/'+btoa(auditor_id)+'/'+btoa(start_date)+'/'+btoa(end_date),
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
					$('.sidebar_penugasan').html(data);
					$(".sidebar_penugasan").toggleClass('is-shift-sidebar-penugasan');
				}
			});
		});

		// OPEN ST
		$('body').on('click', '.open-st', function() {
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($internal_id)?>',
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

		// UPLOAD LAMPIRAN SPBy
		$('body').on('click', '.upload-spby', function() {
			var kategori_spj      = 1;
			var kategori_lampiran = 'BUKTI SPBY';
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_lampiran_spby/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(kategori_spj)+'/'+btoa(kategori_lampiran),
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

		// UPLOAD BUKTI BAYAR, KUITANSI, PAJAK
		$('body').on('click', '.bukti-keuangan', function() {
			var kategori_lampiran = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_sk_lampiran_keuangan/<?=base64_encode($sk_master_id)?>/<?=base64_encode($spj_sk_id)?>/'+btoa(kategori_lampiran),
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

		// TANDA TANGAN SPJ
		$('body').on('click', '.signature-pelaksana', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_signature_pelaksana_sk/<?=base64_encode($sk_master_id)?>/<?=base64_encode($spj_sk_id)?>/'+btoa(spj_pelaksana_id),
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

		$('body').on('click', '.copy-link-spj', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			var url_value = '<?php echo site_url();?>api/espj/spj_pelaksana_sk_ttd/<?=base64_encode($sk_master_id)?>/<?=base64_encode($spj_sk_id)?>/'+btoa(spj_pelaksana_id);
			navigator.clipboard.writeText(url_value);
			prompt('Press Ctrl + C, then Enter to copy to clipboard', url_value);
			Toast.fire({
				icon: 'success',
				title: 'Link url SPJ berhasil di copy'
			});
		});

		$('body').on('click', '.simpan-spby', function() {
			var confirmSPBy = confirm("Apakah anda yakin nomor SPBy sudah benar?");
			if (confirmSPBy)
			{
				var realisasi_satker_id = $("#realisasi_satker_id").val();
				var nomor_spby 				  = $("#nomor_spby").val();
				$.ajax({
					url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_spby/<?=base64_encode($spj_id)?>/'+btoa(realisasi_satker_id)+'/'+btoa(nomor_spby),
					dataType: 'json',
					success: function(data) {
						Toast.fire({
							icon: data.status,
							title: data.msg
						});
					}
				});
			}
		});

		$('body').on('click', '.manage-spby', function() {
			var internal_id = '';
			var kategori    = 'SURAT KEPUTUSAN';
			var kode	 	= '<?=$spj_sk_id?>';
			var nominal     = '<?=($tkotor) * 1?>';
			var satker_id   = '';
			$.ajax({
				type: "POST",
				url: '<?php echo site_url();?>espj/transaksi/manage_spby',
				dataType: 'html',
				data: {
					internal_id: internal_id,
					kategori: kategori,
					kode: kode,
					nominal: nominal,
					satker_id: satker_id,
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
				success: function (data) {
					setTimeout(function(){
						$.unblockUI();
						$('#activator').html(data);
					}, 200);
				}
			});
		});

		$('body').on('click', '.manage-sp2d', function() {
			var internal_id = '';
			var kategori    = 'SURAT KEPUTUSAN';
			var kode	 	= '<?=$spj_sk_id?>';
			var nominal     = '<?=($tkotor) * 1?>';
			var satker_id   = '';
			$.ajax({
				type: "POST",
				url: '<?php echo site_url();?>espj/transaksi/manage_sp2d',
				dataType: 'html',
				data: {
					internal_id: internal_id,
					kategori: kategori,
					kode: kode,
					nominal: nominal,
					satker_id: satker_id,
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
				success: function (data) {
					setTimeout(function(){
						$.unblockUI();
						$('#activator').html(data);
					}, 200);
				}
			});
		});

		$('body').on('click', '.manage-spp', function() {
			var internal_id = '';
			var kategori    = 'SURAT KEPUTUSAN';
			var kode	 	= '<?=$spj_sk_id?>';
			var nominal     = '<?=($tkotor) * 1?>';
			var satker_id   = '';
			$.ajax({
				type: "POST",
				url: '<?php echo site_url();?>espj/transaksi/manage_spp',
				dataType: 'html',
				data: {
					internal_id: internal_id,
					kategori: kategori,
					kode: kode,
					nominal: nominal,
					satker_id: satker_id,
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
				success: function (data) {
					setTimeout(function(){
						$.unblockUI();
						$('#activator').html(data);
					}, 200);
				}
			});
		});

		$('body').on('click', '.manage-spm', function() {
			var internal_id = '';
			var kategori    = 'SURAT KEPUTUSAN';
			var kode	 	= '<?=$spj_sk_id?>';
			var nominal     = '<?=($tkotor) * 1?>';
			var satker_id   = '';
			$.ajax({
				type: "POST",
				url: '<?php echo site_url();?>espj/transaksi/manage_spm',
				dataType: 'html',
				data: {
					internal_id: internal_id,
					kategori: kategori,
					kode: kode,
					nominal: nominal,
					satker_id: satker_id,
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
				success: function (data) {
					setTimeout(function(){
						$.unblockUI();
						$('#activator').html(data);
					}, 200);
				}
			});
		});

		<?php
		if ($header->status == 2 || $header->status == 7)
		{
			?>
			$('body').on('change', '.cb-sesuai-all', function() {
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_sk_status/<?=base64_encode($spj_sk_id)?>/'+btoa('ALL')+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-sesuai").attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_sk_status/<?=base64_encode($spj_sk_id)?>/'+btoa('ALL')+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-sesuai").attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}
					});
				}
			});

			$('body').on('change', '.cb-sesuai', function() {
				var spj_sk_detail_id = $(this).attr("id").split("-")[2];
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_sk_status/<?=base64_encode($spj_sk_id)?>/'+btoa(spj_sk_detail_id)+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#cb-sesuai-"+spj_sk_detail_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.verifikasi == 1)
							{
								$(".cb-sesuai-all").attr('checked', true);
							}
							else
							{
								$(".cb-sesuai-all").attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_sk_status/<?=base64_encode($spj_sk_id)?>/'+btoa(spj_sk_detail_id)+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#cb-sesuai-"+spj_sk_detail_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.verifikasi == 1)
							{
								$(".cb-sesuai-all").attr('checked', true);
							}
							else
							{
								$(".cb-sesuai-all").attr('checked', false);
							}
						}
					});
				}
			});

			$('.add-note-ppk').bind('click', function(e) {
				e.preventDefault();
				var spj_sk_detail_id = $(this).attr("id");
				$.ajax({
					url: '<?php echo site_url();?>espj/transaksi/pengajuan_verifikasi_sk_catatan_ppk/<?=base64_encode($spj_sk_id)?>>/'+btoa(spj_sk_detail_id),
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
			<?php
		}
		?>

		<?php
		if ($header->status == 5)
		{
			?>
			$('body').on('change', '.cb-bayar-all', function() {
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_sk_status/<?=base64_encode($spj_sk_id)?>/'+btoa('ALL')+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-bayar").attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_sk_status/<?=base64_encode($spj_sk_id)?>/'+btoa('ALL')+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$(".cb-bayar").attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}
					});
				}
			});

			$('body').on('change', '.cb-bayar', function() {
				var spj_pelaksana_id = $(this).attr("id").split("-")[2];
				if (this.checked) {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_sk_status/<?=base64_encode($spj_sk_id)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(1),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', true);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.bayar == 1)
							{
								$(".cb-bayar-all").attr('checked', true);
							}
							else
							{
								$(".cb-bayar-all").attr('checked', false);
							}
						}
					});
				} else {
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_pembayaran_sk_status/<?=base64_encode($spj_sk_id)?>/'+btoa(spj_pelaksana_id)+'/'+btoa(0),
						dataType: 'json',
						success: function(data) {
							if (data.status == 'success')
							{
								$("#cb-bayar-"+spj_pelaksana_id).attr('checked', false);
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.bayar == 1)
							{
								$(".cb-bayar-all").attr('checked', true);
							}
							else
							{
								$(".cb-bayar-all").attr('checked', false);
							}
						}
					});
				}
			});

			$('.add-note-bendahara').bind('click', function(e) {
				e.preventDefault();
				var spj_sk_detail_id = $(this).attr("id");
				$.ajax({
					url: '<?php echo site_url();?>espj/transaksi/pengajuan_pembayaran_sk_catatan_bendahara/<?=base64_encode($spj_sk_id)?>/'+btoa(spj_sk_detail_id),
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
			<?php
		}
		?>

		$('.action-cetak-all').bind('click', function(e) {
			e.preventDefault();
			var url = '<?php echo site_url();?>espj/transaksi/pengajuan_sk_cetak_all/<?=base64_encode($sk_master_id)?>/<?=base64_encode($spj_sk_id)?>';
			window.open(url,'_blank');
		});

		$('.export-cms-bri').bind('click', function(e) {
			e.preventDefault();
			var url = '<?php echo site_url();?>espj/transaksi/excel_cms_sk/<?=base64_encode($sk_master_id)?>/<?=base64_encode($spj_sk_id)?>';
			window.open(url, "_blank");
		});

		$('.export-cms-bri2').bind('click', function(e) {
			e.preventDefault();
			var url = '<?php echo site_url();?>espj/transaksi/excel_cms_sk2/<?=base64_encode($sk_master_id)?>/<?=base64_encode($spj_sk_id)?>';
			window.open(url, "_blank");
		});

		$('.hapus-pengajuan-spj').bind('click', function(e) {
			e.preventDefault();
			var spj_pelaksana_id = $(this).attr("id");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_sk_peserta_hapus/<?=base64_encode($spj_sk_id)?>/'+btoa(spj_pelaksana_id);
			var confirmDelete = confirm("Apakah anda yakin akan menghapus pengajuan SPJ ini?");
			if (confirmDelete) {
				window.location.href = url;
			}
		});

		$('.action-hapus-all').bind('click', function(e) {
			e.preventDefault();
			var url = '<?=site_url()?>espj/transaksi/pengajuan_sk_hapus/<?=base64_encode($spj_sk_id)?>';
			var confirmDelete = confirm("Apakah anda yakin akan menghapus pengajuan SPJ ini?");
			if (confirmDelete) {
				window.location.href = url;
			}
		});

		$('.action-ubah-judul').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_sk_ubah_judul/<?=base64_encode($spj_sk_id)?>',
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

		$('.action-ubah-periode').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_sk_ubah_periode/<?=base64_encode($spj_sk_id)?>',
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

		// DOUBLE SPJ
		$('.show-spj').bind('click', function(e) {
			var sk_master_id     = '<?=$sk_master_id?>';
			var spj_sk_id        = '<?=$spj_sk_id?>';
			var spj_sk_detail_id = $(this).attr('id').split('|')[0];
			var pegawai_id       = $(this).attr('id').split('|')[1];
			var periode_awal     = $(this).attr('id').split('|')[2];
			var periode_akhir    = $(this).attr('id').split('|')[3];
			$.ajax({
				dataType: 'html',
				type: "POST",
				url: '<?php echo site_url(); ?>espj/transaksi/get_double_spj_sk',
				data: {
					sk_master_id: sk_master_id,
					spj_sk_id: spj_sk_id,
					spj_sk_detail_id: spj_sk_detail_id,
					pegawai_id: pegawai_id,
					periode_awal: periode_awal,
					periode_akhir: periode_akhir,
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
				success: function (data) {
					$.unblockUI();
					$('#activator').html(data);
				}
			});
		});

		loadKomentar();
		loadKomentarJumlah();

		function loadKomentar()
		{
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/komentar_sk_list/<?=base64_encode($spj_sk_id)?>',
				dataType: 'html',
				beforeSend: function() {
					$('#loading-komentar').show();
				},
				success: function (data) {
					setTimeout(function(){
						$('#loading-komentar').hide();
						$('#content-komentar').html(data);
					}, 500);
				}
			});
		}

		function loadKomentarJumlah()
		{
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/komentar_sk_jumlah/<?=base64_encode($spj_sk_id)?>',
				dataType: 'json',
				success: function (data) {
					setTimeout(function(){
						$('#jumlah-komentar').html(data.jumlah);
					}, 500);
				}
			});
		}
	});
</script>
