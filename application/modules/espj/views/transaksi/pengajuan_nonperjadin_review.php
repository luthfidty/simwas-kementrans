
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>


<script src="https://maps.googleapis.com/maps/api/js?key=xxx&libraries=places"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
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
	.form-control-xs {
		height: calc(1.4125rem);
		padding: 0.15rem 0.15rem;
		font-size: 10px;
		font-weight: 800;
		line-height: 1.5;
		border-radius: 0.2rem;
	}
	.cpointer {
		cursor: pointer;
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
				<div class="card shadow-none box-border">
					<div class="card-header">
						<h3 class="card-title fs14 mt-2"><i class="fa fa-info mr-1 fcred"></i> Harap cek kembali data di bawah ini sebelum disimpan.</h3>
						<?php
						if ($lock == false || $this->auth->role_id() == 1)
						{
							?>
							<div class="card-tools">
								<div class="btn-group">
									<?php
									if ($header->status == 0 || $header->status == 4 || $header->status == 7 && $akses_ppk || $this->auth->role_id() == 1)
									{
										?>
										<button type="button" class="btn btn-sm btn-default action-ubah" title="Ubah Pengajuan"><i class="fa fa-pencil"></i></button>
										<button type="button" class="btn btn-sm btn-default action-hapus" title="Hapus Pengajuan"><i class="fas fa-trash-alt fcred"></i></button>
										<?php
									}
									else
									{
										if ($akses_ppk && $header->status == 2 || $this->auth->role_id() == 5 && $header->status == 2 || $this->auth->role_id() == 14 && $header->status == 2)
										{
											?>
											<button type="button" class="btn btn-sm btn-default action-ubah" title="Ubah Pengajuan"><i class="fa fa-pencil"></i></button>
											<?php
										}
									}
									?>
									<?php
									if ($akses_ppk || $akses_bendahara || $this->auth->role_id() == 5 || $this->auth->role_id() == 8 || $this->auth->role_id() == 1)
									{
										if ($header->status == 5 || $header->status == 6)
										{
											?>
											<button type="button" class="btn btn-sm btn-default manage-akun" title="Penyesuaian Akun"><i class="fa fa-exchange"></i></button>
											<?php
										}
									}
									?>
									<button type="button" class="btn btn-sm btn-default action-cetak" title="Cetak Pengajuan"><i class="fa fa-print"></i></button>
									<button type="button" class="btn btn-sm btn-default action-download" title="Download Semua Dokumen"><i class="fa fa-download"></i></button>
									<button type="button" class="btn btn-sm btn-default action-bukti-fisik" title="Monitoring Penyerahan Bukti Fisik"><i class="fas fa-binoculars"></i></button>
								</div>
							</div>
							<?php
						}
						?>
					</div>
					<div class="card-body fs14 content-list pb-0" style="overflow: auto;">
						<div class="row">
							<div class="col-sm-6">
								<table class="table table-sm table-bordered mb-2">
									<tr style="background: beige;">
										<td align="center" colspan="3" class="fw800">INFORMASI PENGAJUAN</td>
									</tr>
									<tr>
										<td width="40%">Tahun Anggaran</td>
										<td width="1%">:</td>
										<td><?=$header->tahun_anggaran?></td>
									</tr>
									<tr>
										<td>Kode Pengajuan</td>
										<td>:</td>
										<td><?=$header->kode_pengajuan?></td>
									</tr>
									<tr>
										<td>Jenis Belanja</td>
										<td>:</td>
										<td><?=$header->jenis_belanja?></td>
									</tr>
									<tr>
										<td>Sub Jenis Belanja</td>
										<td>:</td>
										<td><?=$header->jenis_belanja_sub_akun?> - <?=$header->jenis_belanja_sub?></td>
									</tr>
									<tr>
										<td>Detail Jenis Belanja</td>
										<td>:</td>
										<td><?=$header->jenis_belanja_sub_detail?></td>
									</tr>
									<?php
									if ($header->tanggal_kuitansi != null)
									{
										?>
										<tr>
											<td>Tanggal Kuitansi/Invoice</td>
											<td>:</td>
											<td><?=tanggal($header->tanggal_kuitansi)?></td>
										</tr>
										<?php
									}
									?>
									<?php
									if ($header->nomor_kuitansi != null)
									{
										?>
										<tr>
											<td>Nomor Kuitansi/Invoice</td>
											<td>:</td>
											<td><?=$header->nomor_kuitansi?></td>
										</tr>
										<?php
									}
									?>
									<?php
									if ($header->nama_supplier != null)
									{
										?>
										<tr>
											<td>Nama Supplier</td>
											<td>:</td>
											<td><?=$header->nama_supplier?></td>
										</tr>
										<?php
									}
									?>
									<?php
									if ($detail)
									{
										?>
										<tr>
											<td>Tanggal Pelaksanaan</td>
											<td>:</td>
											<td><button type="button" class="btn btn-sm btn-tool fcdarkblue m-0" style="background: #e8e8e8;"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></button></td>
										</tr>
										<tr>
											<td>Lokasi Tujuan</td>
											<td>:</td>
											<td>
												<i class="ion-android-pin fcred"></i>
												<?php
												if ($detail_lokasi)
												{
													foreach ($detail_lokasi as $row_lokasi)
													{
														?>
														<b class="fw200 fcgrey"><?=$row_lokasi->provinsi_nama.', '.$row_lokasi->kota_nama?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
														<?php
													}
												}
												else
												{
													?>
													<b class="fw200 fcgrey"><?=$detail->provinsi.', '.$detail->lokasi?></b>
													<?php
												}
												?>
											</td>
										</tr>
										<?php
									}
									?>
								</table>
								<table class="table table-sm table-bordered mb-0" width="100%">
									<tr style="background: beige;">
										<td align="center" colspan="8" class="fw800">PEGAWAI YANG MENGAJUKAN</td>
									</tr>
									<tr>
										<td colspan="2" width="23%">NIP</td>
										<td align="center" width="1%">:</td>
										<td colspan="6"><?=$header->pegawai_nip?></td>
									</tr>
									<tr>
										<td colspan="2">Nama</td>
										<td align="center">:</td>
										<td colspan="5"><?=$header->pegawai_nama?></td>
									</tr>
									<tr>
										<td colspan="2">Satuan Kerja</td>
										<td align="center">:</td>
										<td colspan="5"><?=$header->satuan_kerja?></td>
									</tr>
								</table>
							</div>
							<div class="col-sm-6">
								<table class="table table-sm table-bordered mb-2">
									<tr style="background: beige;">
										<td align="center" colspan="3" class="fw800">INFORMASI AKUN / BUKTI / KUITANSI PEMBAYARAN</td>
									</tr>
									<tr>
										<td width="30%">Nomor Bukti</td>
										<td width="1%">:</td>
										<td>
											<!-- <input type="text" name="nomor_bukti" value="<?=$header->nomor_bukti?>" class="form-control form-control-sm" placeholder="Nomor Bukti" <?php if ($akses_ppk && $header->status == 7 || $akses_ppk && $header->status == 2 || $akses_bendahara && $header->status == 5 || $akses_bendahara && $header->status == 6 || $this->auth->role_id() == 5 && $header->status == 5) { echo ''; } else { echo 'readonly'; } ?>> -->
											<input type="text" name="nomor_bukti" value="<?=$header->nomor_bukti?>" class="form-control form-control-sm" placeholder="Nomor Bukti">
										</td>
									</tr>
									<tr>
										<td>Akun</td>
										<td>:</td>
										<td>
											<!-- <input type="text" name="akun" value="<?=$header->akun?>" class="form-control form-control-sm" placeholder="Akun" <?php if ($akses_ppk && $header->status == 7 || $akses_ppk && $header->status == 2 || $akses_bendahara && $header->status == 5 || $akses_bendahara && $header->status == 6 || $this->auth->role_id() == 5 && $header->status == 5) { echo ''; } else { echo 'readonly'; } ?>> -->
											<input type="text" name="akun" value="<?=$header->akun?>" class="form-control form-control-sm" placeholder="Akun">
										</td>
									</tr>
									<tr>
										<td>Keterangan Lain</td>
										<td>:</td>
										<td>
											<!-- <textarea name="keterangan_lain" class="form-control form-control-sm" placeholder="Keterangan Lain" rows="4" <?php if ($akses_ppk && $header->status == 7 || $akses_ppk && $header->status == 2 || $akses_bendahara && $header->status == 5 || $akses_bendahara && $header->status == 6 || $this->auth->role_id() == 5 && $header->status == 5) { echo ''; } else { echo 'readonly'; } ?>><?=$header->keterangan_lain?></textarea> -->
											<textarea name="keterangan_lain" class="form-control form-control-sm" placeholder="Keterangan Lain" rows="4"><?=$header->keterangan_lain?></textarea>
										</td>
									</tr>
								</table>
								<?php
								if ($header->supplier_id != '')
								{
									?>
									<table class="table table-sm table-bordered mb-0" width="100%">
										<tr style="background: beige;">
											<td align="center" colspan="3" class="fw800">INFORMASI SUPPLIER</td>
										</tr>
										<?php
										if ($header->supplier_nama_alias != '')
										{
											?>
											<tr>
												<td width="30%">Nama Supplier</td>
												<td align="center" width="1%">:</td>
												<td><?=$header->supplier_nama_alias?></td>
											</tr>
											<?php
										}
										?>
										<?php
										if ($header->supplier_nama_perusahaan != '')
										{
											?>
											<tr>
												<td>Nama Perusahaan</td>
												<td align="center">:</td>
												<td><?=$header->supplier_nama_perusahaan?></td>
											</tr>
											<?php
										}
										?>
										<?php
										if ($header->supplier_npwp == '' || $header->supplier_npwp == '0')
										{
										}
										else
										{
											?>
											<tr>
												<td>Nomor NPWP</td>
												<td align="center">:</td>
												<td><?=$header->supplier_npwp?></td>
											</tr>
											<?php
										}
										?>
									</table>
									<?php
								}
								?>
							</div>
							<div class="col-sm-12">
								<table class="table table-sm table-bordered mt-2" width="100%">
									<tr style="background: beige;">
										<td align="center" colspan="10" class="fw800">INFORMASI RINCIAN BIAYA</td>
									</tr>
									<tr>
										<td colspan="2" width="10%">Uraian SPJ</td>
										<td align="center" width="1%">:</td>
										<td colspan="7"><?=$header->uraian?></td>
									</tr>
									<?php
									if ($header->kategori == 2)
									{
										?>
										<tr style="background: beige;">
											<td align="center" colspan="5" width="60%">Kategori SPJ</td>
											<td align="center" width="10%">Pax</td>
											<td align="center" width="10%">Harga</td>
											<td align="center" width="10%">Jumlah</td>
											<td align="center" width="10%">Hari</td>
											<td align="center" width="10%">Total</td>
										</tr>
										<?php
									}
									?>
									<?php
									$no      = 1;
									$tjumlah = 0;
									foreach ($detail_rinci as $row)
									{
										if ($row->kategori == 1)
										{
											$kategori_spj = 'Fullboard';
										}
										else if ($row->kategori == 2)
										{
											$kategori_spj = 'Fullday';
										}
										else if ($row->kategori == 3)
										{
											$kategori_spj = 'Halfday';
										}
										else if ($row->kategori == 4)
										{
											$kategori_spj = 'Room Only';
										}
										else if ($row->kategori == 5)
										{
											$kategori_spj = 'Additional';
										}
										else
										{
											$kategori_spj = 'Non Perjadin';
										}

										if ($row->keterangan != '')
										{
											$keterangan_spj = '<i class="fcgrey ml-1">('.$row->keterangan.')</i>';
										}
										else
										{
											$keterangan_spj = '';
										}

										$jumlah_biaya = ($row->kuantitas * 1) * ($row->harga * 1);
										$total_biaya  = $jumlah_biaya * ($row->hari * 1);
										$tjumlah += $row->jumlah * 1;
										?>
										<?php
										if ($header->kategori == 2)
										{
											?>
											<tr>
												<td colspan="5">
													<?php if ($header->kategori == 1) { echo $row->jenis_belanja.' - ('.$row->jenis_belanja_sub_akun.') '.$row->jenis_belanja_sub.' - '.$row->jenis_belanja_sub_detail; } else { echo $kategori_spj.''.$keterangan_spj; } ?>
												</td>
												<td align="center"><?=rupiah2($row->kuantitas * 1)?> Qty</td>
												<td align="right"><?=rupiah2($row->harga * 1)?></td>
												<td align="right"><?=rupiah2($jumlah_biaya)?></td>
												<td align="center"><?=rupiah2($row->hari * 1)?> Hari</td>
												<td align="right"><?=rupiah2($total_biaya)?></td>
											</tr>
											<?php
										}
										?>
										<?php
									}
									?>
									<tr>
										<td colspan="7">&nbsp;</td>
										<td align="center" class="fw800">Jumlah</td>
										<td colspan="2" align="right" class="fw800"><?=rupiah2($tjumlah)?></td>
									</tr>
									<?php
									$jenis_pajak = json_decode($header->pajak_jenis);
									?>
									<tr>
										<td align="center" colspan="7" style="background: beige;"><button type="button" class="btn btn-xs btn-success add-lampiran mr-1" id="BUKTI NON SPJ" title="Tambah Bukti Lampiran"><i class="fa fa-plus"></i></button>Bukti Lampiran</td>
										<td align="center" colspan="3" style="background: beige;">Dasar Pengenaan Pajak</td>
									</tr>
									<tr>
										<td colspan="7">
											<?php
											if ($detail_bukti)
											{
												echo "<ul class='mb-0'>";
												foreach ($detail_bukti as $row_bukti)
												{
													?>
													<li class="ml-2" style="border-bottom: 1px dashed #b2b2b2;">
														<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_bukti->file_pendukung?>" target="_blank">
															<?=$row_bukti->file_pendukung?>
															<?php
															if (trim($row_bukti->keterangan) != '')
															{
																echo '<span class="fcgrey">(<i>'.$row_bukti->keterangan.'</i>)</span>';
															}
															?>
														</a>
														<select name="bukti_fisik" id="<?=$row_bukti->id?>" class="ubah-bukti form-control form-control-xs" style="width: auto;display: initial;color: #3f51b5;border: 1px solid #3f51b5;">
															<option value="0" <?php if ($row_bukti->jenis == '0') echo 'selected'; ?>>SOFTFILE</option>
															<option value="1" <?php if ($row_bukti->jenis == '1') echo 'selected'; ?>>HARDFILE</option>
														</select>
														<a href="<?=site_url().'espj/transaksi/pengajuan_nonperjadin_hapus_bukti/'.base64_encode($spj_non_id).'/'.base64_encode($row_bukti->id)?>" class="ml-2" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
													</li>
													<?php
												}
												echo "</ul>";
											}
											else
											{
												?>
												<center>
													<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> Bukti lampiran tidak tersedia</h6>
												</center>
												<?php
											}
											?>
										</td>
										<td align="right">DPP</td>
										<td align="right" colspan="2"><?=rupiah2($header->pajak_dpp)?></td>
									</tr>
									<tr style="background: beige;">
										<td align="center" colspan="4" width="30%">
											<?php if ($header->status == 2 || $header->status == 7) { if ($akses_ppk) { ?> <button type="button" class="btn btn-xs btn-info mr-2 add-note-ppk" title="Tambahkan Catatan PPK"><i class="fa fa-sticky-note-o"></i></button><?php } } ?>Catatan PPK
										</td>
										<td align="center" colspan="3" width="30%">
											<?php if ($header->status == 5) { if ($akses_bendahara) { ?> <button type="button" class="btn btn-xs btn-info mr-2 add-note-bendahara" title="Tambahkan Catatan Bendahara"><i class="fa fa-sticky-note-o"></i></button><?php } } ?>Catatan Bendahara
										</td>
										<td align="center">Jenis Pajak</td>
										<td align="center" colspan="2">Nominal Pajak</td>
									</tr>
									<?php
									if ($jenis_pajak)
									{
										$no_pajak = 1;
										$tpajak = 0;
										foreach ($jenis_pajak as $key => $value)
										{
											$master_pajak = $this->spj_non_model->get_jenis_pajak($value->jenis_pajak_id);
											$tpajak += $value->jenis_pajak_nominal * 1;
											?>
											<tr>
												<?php
												if ($no_pajak == 1)
												{
													?>
													<td align="center" colspan="4" rowspan="<?=COUNT($jenis_pajak) + 1?>"><?php if (trim($header->catatan_ppk) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$header->catatan_ppk."</span>"; }?></td>
													<td align="center" colspan="3" rowspan="<?=COUNT($jenis_pajak) + 1?>"><?php if (trim($header->catatan_bendahara) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$header->catatan_bendahara."</span>"; }?></td>
													<?php
												}
												?>
												<td align="right"><?=$master_pajak->nama?> (<?=$value->jenis_pajak_tarif * 1?>%)</td>
												<td colspan="2" align="right"><?=rupiah2($value->jenis_pajak_nominal)?></td>
											</tr>
											<?php
											$no_pajak++;
										}
									}
									else
									{
										?>
										<tr>
											<td align="center" colspan="4" rowspan="2">
												<?php if (trim($header->catatan_ppk) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$header->catatan_ppk."</span>"; }?>
											</td>
											<td align="center" colspan="3" rowspan="2">
												<?php if (trim($header->catatan_bendahara) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$header->catatan_bendahara."</span>"; }?>
											</td>
											<td align="center" colspan="3"><i class="fw200 fcgrey"><i class="fa fa-info-circle mr-1"></i>Pajak tidak tersedia</i></td>
										</tr>
										<?php
									}
									?>
									<tr>
										<td align="center" class="fw800">Jumlah</td>
										<td colspan="2" align="right" class="fw800"><?=rupiah2($tpajak)?></td>
									</tr>
									<tr>
										<td colspan="4">
											&nbsp;
										</td>
										<td colspan="3" align="center" class="fw800">
											<span>YANG MENGAJUKAN</span><br>
											<?php
											if ($header->ttd == 0)
											{
												if ($header->my_user == $this->auth->user_id())
												{
													?>
													<button type="button" class="btn btn-success btn-sm alert-success mb-2 mt-1 signature" id="<?=$header->id?>" style="height: 70px;"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
													<?php
												}
												else
												{
													echo '<h4 class="fw200 text-center py-4 mx-4 mt-1 fs16" style="color: #ccc;border: 1px dashed #ccc;"><i>&nbsp;</i></h4>';
												}
											}
											else
											{
												echo '<img src="'.$header->ttd_pelaksana.'" style="width: 50%;">';
												?>
												<br>
												<?php if ($header->ttd_by_name_pelaksana != '') { echo "<i class='fw200 fs12 fcgrey'>signature by ".$header->ttd_by_name_pelaksana." <br> ".$header->ttd_on."</i>"; } else { echo "<i class='fw200 fs12 fcgrey'>signature by System - ".$header->ttd_on."</i>"; } ?>
												<?php
												if ($this->auth->role_id() == 1)
												{
													?>
													<a class="ml-2" onclick="return confirm('Apakah anda yakin akan menarik kembali tanda tangan atas nama <?=$header->pegawai_nama?>?');" href="<?=site_url().'espj/transaksi/revoke_signature_nonperjadin/'.base64_encode($spj_non_id)?>" title="Revoke Signature"><i class="fa fa-refresh fcorange"></i></a>
													<?php
												}
												?>
												<?php
											}
											?>
											<br><?=$header->pegawai_nama?><br>
										</td>
										<td colspan="3" align="center" class="fw800">
											<span>PENERIMA UANG</span><br>
											<?php
											if ($header->ttd_penerima == 0)
											{
												if ($header->ttd_nama_penerima == null)
												{
													echo '<h4 class="fw200 text-center py-4 mx-4 mt-1 fs16" style="color: #ccc;border: 1px dashed #ccc;"><i>Penerima Uang Belum Dipilih</i></h4>';
												}
												else
												{
													if ($header->my_user_penerima == $this->auth->user_id())
													{
														?>
														<button type="button" class="btn btn-success btn-sm alert-success mb-2 mt-1 signature-penerima" id="<?=$header->id?>" style="height: 70px;"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
														<?php
													}
													else
													{
														if ($header->ttd_id_penerima == 0)
														{
															?>
															<button type="button" class="btn btn-default btn-sm copy-link-spj py-4 px-4 mb-2 mt-1"><i class="fa fa-clone fs16"></i> Share Link TTD</button>
															<?php
														}
														else
														{
															echo '<h4 class="fw200 text-center py-4 mx-4 mt-1 fs16" style="color: #ccc;border: 1px dashed #ccc;"><i>&nbsp;</i></h4>';
														}
													}
												}
											}
											else
											{
												if ($header->ttd_id_penerima == 0)
												{
													echo '<img src="'.$header->ttd_img_penerima.'" style="width: 40%;">';
												}
												else
												{
													echo '<img src="'.$header->ttd_penerima_img.'" style="width: 40%;">';
												}
												?>
												<br>
												<?php if ($header->ttd_by_name_penerima != '') { echo "<i class='fw200 fs12 fcgrey'>signature by ".$header->ttd_by_name_penerima." <br> ".$header->ttd_on_penerima."</i>"; } else { echo "<i class='fw200 fs12 fcgrey'>signature by System - ".$header->ttd_on_penerima."</i>"; } ?>
												<?php
												if ($this->auth->role_id() == 1)
												{
													?>
													<a class="ml-2" onclick="return confirm('Apakah anda yakin akan menarik kembali tanda tangan atas nama <?=$header->pegawai_nama?>?');" href="<?=site_url().'espj/transaksi/revoke_signature_penerima_nonperjadin/'.base64_encode($spj_non_id)?>" title="Revoke Signature"><i class="fa fa-refresh fcorange"></i></a>
													<?php
												}
												?>
												<?php
											}
											?>
											<div class="row">
												<div class="col-sm-12">
													<div class="input-group input-group-sm" style="width: fit-content;">
														<?= form_dropdown('penerima', $list_penerima, set_value('penerima', isset($default['penerima']) ? $default['penerima'] : $header->ttd_id_penerima.':'.$header->ttd_nama_penerima), '', "id='penerima' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;'") ?>
														<span class="input-group-append">
															<button type="button" class="btn btn-default btn-sm save-penerima" title="Set Penerima Uang"><i class="fa fa-save fs14"></i></button>
														</span>
													</div>
												</div>
											</div>
										</td>
									</tr>
								</table>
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
					if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
					{
						?>
						<div class="col-sm-12 mb-2">
							<span class="fw800 fs14"><i class="fa fa-bank fcgreen mr-1 fs12"></i> Pembebanan Realisasi Biaya</span>
							<?= form_dropdown('realisasi_satker_id', $list_satker, set_value('realisasi_satker_id', isset($default['realisasi_satker_id']) ? $default['realisasi_satker_id'] : $realisasi_satker_id), '', "id='realisasi_satker_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
						</div>
						<!-- <div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Surat Perintah Bayar</span>
							<div class="input-group input-group-sm">
								<input type="text" name="nomor_spby" id="nomor_spby" value="<?=$header->spby?>" placeholder="Masukan nomor SPBy" class="form-control">
								<span class="input-group-append">
									<button type="button" class="btn btn-default btn-flat upload-spby" title="Upload Dokumen SPBy"><i class="fas fa-upload"></i></button>
									<button type="button" name="simpan_spby" value="submit" class="btn btn-info btn-flat simpan-spby">Simpan SPBy</button>
								</span>
							</div>
						</div>
						<?php
						if ($lampiran_spby)
						{
							?>
							<div class="col-sm-12">
								<table class="table table-sm table-bordered fs14">
									<?php
									foreach ($lampiran_spby as $row_spby)
									{
										?>
										<tr>
											<td>
												<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_spby->file_pendukung?>" target="_blank" style="overflow-wrap: anywhere;">
													<?=$row_spby->file_pendukung?>
													<?php
													if (trim($row_spby->keterangan) != '')
													{
														echo '<span class="fcgrey">(<i>'.$row_spby->keterangan.'</i>)</span>';
													}
													?>
												</a>
												<a href="<?=site_url().'espj/transaksi/pengajuan_nonperjadin_hapus_bukti/'.base64_encode($spj_non_id).'/'.base64_encode($row_spby->id)?>" class="ml-2" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti SPBy"><i class="fa fa-trash fcred"></i></a>
											</td>
										</tr>
										<?php
									}
									?>
								</table>
							</div>
							<?php
						}
						?> -->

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
					?>
					<?php
					if ($header->status == 0 || $header->status == 1 || $header->status == 4) {
						# code...
					} else {
						if ($header->verifikasi == 1)
						{
							$status_verifikasi = 'fa fa-check-square cpointer';
							$color_verifikasi  = 'green';
							$label_verifikasi  = 'Sudah Verifikasi';
						}
						else
						{
							$status_verifikasi = 'fa fa-square-o cpointer';
							$color_verifikasi  = 'orange';
							$label_verifikasi  = 'Belum Verifikasi';
						}

						if ($this->auth->role_id() == 1 && $header->status == 2 || $this->auth->role_id() == 1 && $header->status == 7 || $this->auth->role_id() == 13 && $header->status == 2 || $this->auth->role_id() == 14 && $header->status == 2 || $this->auth->role_id() == 13 && $header->status == 7 || $this->auth->role_id() == 14 && $header->status == 7 || $this->auth->role_id() == 5 && $header->status == 2 || $this->auth->role_id() == 5 && $header->status == 7 || $this->auth->user_id() == 156 && $header->status == 2 || $this->auth->user_id() == 156 && $header->status == 7) {
							if ($header->verifikasi == 1) {
								$action_verifikasi = 'unverifikasi';
								$title_verifikasi  = 'Klik disini untuk verifikasi ulang';
							} else {
								$action_verifikasi = 'verifikasi';
								$title_verifikasi  = 'Klik disini untuk verifikasi';
							}
						} else {
							$action_verifikasi = '';
							$title_verifikasi  = '';
						}
						?>
						<div class="col-sm-12 mt-2">
							<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1 fs12"></i> Status Verifikasi</span>
							<div class="card p-2 mb-0" style="border: 1px dashed grey;box-shadow: none;">
								<span class="fw800" style="font-family: 'Source Sans Pro';text-align: -webkit-center;font-size: 20px;color: <?=$color_verifikasi?>;" title="<?=$title_verifikasi?>"><i class="<?=$status_verifikasi?> <?=$action_verifikasi?>"></i> <?=$label_verifikasi?></span>
								<?php
								if ($header->verifikasi == 1) {
									if ($header->verifikasi_by_name != null) {
										echo '<span class="fs14 text-gray text-center font-italic">By '.$header->verifikasi_by_name.'</span>';
									}
								}
								?>
							</div>
						</div>
						<?php
					}
					?>
					<div class="col-sm-12 mt-2">
						<span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
						<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;display: flow-root;">
							<span class="fcgrey fs14 float-left">Nominal Pajak</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($header->pajak_nominal)?></span>
							<br>
							<span class="fcgrey fs14 float-left">Nominal Biaya</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($tjumlah)?></span>
						</div>
						<div class="card p-2 mb-2" style="border: 1px dashed green;background: aliceblue;box-shadow: none;">
							<span class="fcgreen" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b class="float-right"><?=rupiah2($tjumlah)?></b></span>
						</div>
					</div>
					<div class="col-sm-12 mb-2">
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
												<a href="<?=site_url().'espj/transaksi/pengajuan_nonperjadin_hapus_bukti/'.base64_encode($spj_non_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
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
												<a href="<?=site_url().'espj/transaksi/pengajuan_nonperjadin_hapus_bukti/'.base64_encode($spj_non_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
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
												<a href="<?=site_url().'espj/transaksi/pengajuan_nonperjadin_hapus_bukti/'.base64_encode($spj_non_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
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
							<div class="row">
								<div class="col-sm-4">
									<button type="button" class="btn btn-info btn-sm bukti-keuangan" id="PEMBAYARAN SPJ"><i class="fa fa-upload"></i><br>Upload Bukti Pembayaran</button>
								</div>
								<div class="col-sm-4">
									<button type="button" class="btn btn-info btn-sm bukti-keuangan" id="KUITANSI SPJ"><i class="fa fa-upload"></i><br>Upload Bukti Kuitansi</button>
								</div>
								<div class="col-sm-4">
									<button type="button" class="btn btn-info btn-sm bukti-keuangan" id="BUKTI PAJAK"><i class="fa fa-upload"></i><br>Upload Bukti Potong Pajak</button>
								</div>
							</div>
							<?php
						}
						?>
					</div>
					<div class="col-sm-12">
						<div class="row">
							<input type="hidden" name="spj_non_id" value="<?=$spj_non_id?>">
							<?php
							if ($this->auth->user_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 14) {
								?>
								<div class="col-sm-12">
									<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 mt-2 fw800" type="submit" value="simpan_pembayaran" name="simpan_pembayaran">Simpan Perubahan</button>
								</div>
								<?php
							}
							?>
							<?php
							if ($header->status == 0 || $header->status == 4)
							{
								?>
								<div class="col-sm-12">
									<div class="mb-2 fs14 p-2" style="display: flex;border: 1px dashed green;border-radius: 5px;">
										<input type="checkbox" name="setuju" value="1" class="form-control mr-2" required style="width: 25px;cursor: pointer;margin-top: -7px;"> Saya telah mengisi data tersebut dengan benar dan sesuai dengan kondisi riil.
									</div>
								</div>
								<div class="col-sm-6">
									<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-success btn-block alert-success mb-2 fw800" type="submit" value="kirim" name="kirim" <?php if ($header->ttd == 0) { echo "disabled"; } ?>>Kirim & Ajukan</button>
								</div>
								<div class="col-sm-6">
									<a href="<?=site_url()?>espj/transaksi/pengajuan" class="btn btn-sm btn-danger btn-block mb-2 fw800">Batal</a>
								</div>
								<?php
							}
							else if ($header->status == 1)
							{
								if ($akses_ppk)
								{
									?>
									<div class="col-sm-6">
										<button onclick="return confirm('Apakah anda yakin akan menerima pengajuan ini?');" class="btn btn-sm btn-primary btn-block alert-primary mb-2 fw800" type="submit" value="terima" name="terima">Terima</button>
									</div>
									<div class="col-sm-6">
										<button class="btn btn-sm btn-danger btn-block mb-2 fw800" type="button" data-toggle="modal" data-target="#modal-tolak">Kembalikan</button>
									</div>
									<?php
								}
							}
							else if ($header->status == 2 || $header->status == 7)
							{
								if ($akses_ppk)
								{
									if ($this->auth->role_id() == 14)
									{
										?>
										<div class="col-sm-12">
											<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 mt-2 fw800" type="submit" value="verifikasi" name="verifikasi">Simpan Verifikasi</button>
										</div>
										<?php
									}
									else if ($this->auth->role_id() == 13 || $this->auth->user_id() == 156)
									{
										?>
										<div class="col-sm-12">
											<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 mt-2 fw800" type="submit" value="verifikasi" name="verifikasi">Simpan Verifikasi</button>
										</div>
										<div class="col-sm-12">
											<button onclick="return confirm('Apakah anda yakin akan memproses pembayaran?');" class="btn btn-sm btn-success btn-block alert-success mb-2 mt-2 fw800" type="submit" value="kirim_verifikasi" name="kirim_verifikasi" <?php if ($detail_pelaksana_ttd || COUNT($detail_pelaksana_waiting3) != 0 || $header->verifikasi == 0) { echo "disabled"; } ?>>Proses Pembayaran Ke Bendahara</button>
										</div>
										<div class="col-sm-12">
											<button class="btn btn-sm btn-danger btn-block mb-2 mt-2 fw800" type="button" data-toggle="modal" data-target="#modal-tolak">Kembalikan</button>
										</div>
										<?php
									}
								}
							}
							else if ($header->status == 3)
							{
								if ($akses_bendahara)
								{
									?>
									<div class="col-sm-12">
										<button onclick="return confirm('Apakah anda yakin akan memproses pembayaran pengajuan ini?');" class="btn btn-sm btn-primary btn-block alert-primary mb-2 fw800" type="submit" value="proses_pembayaran" name="proses_pembayaran">Proses Pembayaran</button>
									</div>
									<?php
								}
							}
							else if ($header->status == 5)
							{
								if ($akses_bendahara)
								{
									?>
									<div class="col-sm-12">
										<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 mt-2 fw800" type="submit" value="simpan_pembayaran" name="simpan_pembayaran">Simpan Perubahan</button>
									</div>
									<div class="col-sm-12">
										<button onclick="return confirm('Apakah semua SPJ telah dibayar?');" class="btn btn-sm btn-success btn-block alert-success mb-2 fw800" type="submit" value="pembayaran" name="pembayaran">Selesaikan Pembayaran</button>
									</div>
									<div class="col-sm-12">
										<button class="btn btn-sm btn-danger btn-block mb-2 fw800" type="button" data-toggle="modal" data-target="#modal-tolak-bendahara">Kembalikan Ke PPK</button>
									</div>
									<?php
								}
								else if ($this->auth->role_id() == 5 || $this->auth->role_id() == 14)
								{
									?>
									<div class="col-sm-12">
										<button class="btn btn-sm btn-primary btn-block alert-primary mb-2 mt-2 fw800" type="submit" value="simpan_pembayaran" name="simpan_pembayaran">Simpan Perubahan</button>
									</div>
									<?php
								}
							}
							?>
						</div>
					</div>
					<?php echo form_close() ?>
					<?php
					if ($this->auth->user_id() == 582) {
						?>
						<?php echo form_open($this->uri->uri_string(), 'id="form-mak" class="form-horizontal form-validation" '); ?>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-money fcgreen mr-1 fs12"></i> Pemetaan Kode Anggaran</span>
							<?php
							if ($this->auth->user_id() == 1 || $akses_ppk && $this->auth->role_id() == 13 || $akses_bendahara) {
								?>
								<button type="button" class="btn btn-sm btn-default float-right add-anggaran" title="Tambah Pemetaan Anggaran"><i class="fa fa-plus"></i> Tambah</button>
								<?php
							}
							?>
							<div id="space-mak" class="mb-2">
								<?php
								if ($spj_realisasi) {
									foreach ($spj_realisasi as $row_realisasi) {
										?>
										<div class="card p-2 mt-2 mb-0 shadow-none box-border">
											<input type="hidden" name="id_realisasi[]" value="<?=$row_realisasi->id?>">
											<input type="hidden" name="kode_sts_history[]" id="kode_sts_history_<?=$row_realisasi->id?>" value="<?=$row_realisasi->kode_sts_history?>">
											<div class="form-group mb-2">
												<?= form_dropdown('kode_kegiatan[]', $list_kegiatan, set_value('kode_kegiatan', isset($default['kode_kegiatan']) ? $default['kode_kegiatan'] : $row_realisasi->kode_kegiatan), '', "id='kode_kegiatan_$row_realisasi->id' class='kode_kegiatan form-control form-control-sm select2' required disabled") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_output[]', $list_output, set_value('kode_output', isset($default['kode_output']) ? $default['kode_output'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output), '', "id='kode_output_$row_realisasi->id' class='kode_output form-control form-control-sm select2' required disabled") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_suboutput[]', $list_suboutput, set_value('kode_suboutput', isset($default['kode_suboutput']) ? $default['kode_suboutput'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output.'.'.$row_realisasi->kode_suboutput), '', "id='kode_suboutput_$row_realisasi->id' class='kode_suboutput form-control form-control-sm select2' required disabled") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_komponen[]', $list_komponen, set_value('kode_komponen', isset($default['kode_komponen']) ? $default['kode_komponen'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output.'.'.$row_realisasi->kode_suboutput.'.'.$row_realisasi->kode_komponen), '', "id='kode_komponen_$row_realisasi->id' class='kode_komponen form-control form-control-sm select2' required disabled") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_subkomponen[]', $list_subkomponen, set_value('kode_subkomponen', isset($default['kode_subkomponen']) ? $default['kode_subkomponen'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output.'.'.$row_realisasi->kode_suboutput.'.'.$row_realisasi->kode_komponen.'.'.$row_realisasi->kode_subkomponen), '', "id='kode_subkomponen_$row_realisasi->id' class='kode_subkomponen form-control form-control-sm select2' required") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_akun[]', $list_akuns, set_value('kode_akun', isset($default['kode_akun']) ? $default['kode_akun'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output.'.'.$row_realisasi->kode_suboutput.'.'.$row_realisasi->kode_komponen.'.'.$row_realisasi->kode_subkomponen.'.'.$row_realisasi->kode_akun), '', "id='kode_akun_$row_realisasi->id' class='kode_akun form-control form-control-sm select2' required") ?>
											</div>
											<div class="form-group mb-2">
												<?= form_dropdown('kode_item[]', $list_item, set_value('kode_item', isset($default['kode_item']) ? $default['kode_item'] : $row_realisasi->kode_kegiatan.'.'.$row_realisasi->kode_output.'.'.$row_realisasi->kode_suboutput.'.'.$row_realisasi->kode_komponen.'.'.$row_realisasi->kode_subkomponen.'.'.$row_realisasi->kode_akun.'.'.$row_realisasi->kode_item), '', "id='kode_item_$row_realisasi->id' class='kode_item form-control form-control-sm select2' required") ?>
											</div>
											<div class="form-group row mb-0">
												<label class="col-sm-4 mt-1 fs14">Nilai Realisasi</label>
												<?php
												if ($this->auth->user_id() == 1 || $akses_ppk && $this->auth->role_id() == 13 || $akses_bendahara) {
													?>
													<div class="col-sm-6">
														<input type="text" alt="integer" name="nilai[]" class="form-control form-control-sm text-right nilai-realisasi" value="<?=$row_realisasi->nilai * 1?>" placeholder="Nilai Realisasi" required/>
													</div>
													<div class="col-sm-2">
														<button type="button" class="btn btn-sm btn-block btn-danger remove-anggaran" title="Hapus Pemetaan Anggaran"><i class="fa fa-trash"></i></button>
													</div>
													<?php
												} else {
													?>
													<div class="col-sm-8">
														<input type="text" alt="integer" name="nilai[]" class="form-control form-control-sm text-right nilai-realisasi" value="<?=$row_realisasi->nilai * 1?>" placeholder="Nilai Realisasi" readonly required/>
													</div>
													<?php
												}
												?>

											</div>
										</div>
										<?php
									}
								} else {
									?>
									<div class="card p-2 mt-2 mb-0 shadow-none box-border">
										<input type="hidden" name="kode_sts_history[]" id="kode_sts_history_1" value="<?=$status_history->kode_sts_history?>">
										<div class="form-group mb-2">
											<?= form_dropdown('kode_kegiatan[]', $list_kegiatan, set_value('kode_kegiatan', isset($default['kode_kegiatan']) ? $default['kode_kegiatan'] : ''), '', "id='kode_kegiatan_1' class='kode_kegiatan form-control form-control-sm select2' required disabled") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_output[]', $list_output, set_value('kode_output', isset($default['kode_output']) ? $default['kode_output'] : ''), '', "id='kode_output_1' class='kode_output form-control form-control-sm select2' required disabled") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_suboutput[]', $list_suboutput, set_value('kode_suboutput', isset($default['kode_suboutput']) ? $default['kode_suboutput'] : ''), '', "id='kode_suboutput_1' class='kode_suboutput form-control form-control-sm select2' required disabled") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_komponen[]', $list_komponen, set_value('kode_komponen', isset($default['kode_komponen']) ? $default['kode_komponen'] : ''), '', "id='kode_komponen_1' class='kode_komponen form-control form-control-sm select2' required disabled") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_subkomponen[]', $list_subkomponen, set_value('kode_subkomponen', isset($default['kode_subkomponen']) ? $default['kode_subkomponen'] : ''), '', "id='kode_subkomponen_1' class='kode_subkomponen form-control form-control-sm select2' required") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_akun[]', $list_akuns, set_value('kode_akun', isset($default['kode_akun']) ? $default['kode_akun'] : ''), '', "id='kode_akun_1' class='kode_akun form-control form-control-sm select2' required") ?>
										</div>
										<div class="form-group mb-2">
											<?= form_dropdown('kode_item[]', $list_item, set_value('kode_item', isset($default['kode_item']) ? $default['kode_item'] : ''), '', "id='kode_item_1' class='kode_item form-control form-control-sm select2' required") ?>
										</div>
										<div class="form-group row mb-0">
											<label class="col-sm-4 mt-1 fs14">Nilai Realisasi</label>
											<?php
											if ($this->auth->user_id() == 1 || $akses_ppk && $this->auth->role_id() == 13 || $akses_bendahara) {
												?>
												<div class="col-sm-6">
													<input type="text" alt="integer" name="nilai[]" class="form-control form-control-sm text-right nilai-realisasi" value="<?=$tjumlah?>" placeholder="Nilai Realisasi" required/>
												</div>
												<div class="col-sm-2">
													<button type="button" class="btn btn-sm btn-block btn-danger remove-anggaran" title="Hapus Pemetaan Anggaran"><i class="fa fa-trash"></i></button>
												</div>
												<?php
											} else {
												?>
												<div class="col-sm-8">
													<input type="text" alt="integer" name="nilai[]" class="form-control form-control-sm text-right nilai-realisasi" value="<?=$tjumlah?>" placeholder="Nilai Realisasi" readonly required/>
												</div>
												<?php
											}
											?>
										</div>
									</div>
									<?php
								}
								?>
							</div>
							<?php
							if ($this->auth->user_id() == 1 || $akses_ppk && $this->auth->role_id() == 13 || $akses_bendahara) {
								?>
								<input type="hidden" name="tahun" value="<?=$header->tahun_anggaran?>">
								<input type="hidden" name="kategori" value="<?php if ($header->kategori == 2) { echo 'PAKET MEETING'; } else { echo 'NONPERJADIN'; } ?>">
								<input type="hidden" name="internal_id" value="<?=$header->internal_id?>">
								<input type="hidden" name="spj_id" value="<?=$spj_non_id?>">
								<button type="submit" name="simpan_mak" value="simpan_mak" class="btn btn-md btn-success btn-block mb-2 float-right form-mak-save"><i class="fa fa-check-circle"></i> Simpan Peta Anggaran <img class="dnone form-mak-loading" src="<?php echo base_url(); ?>loading.gif"></button>
								<?php
							}
							?>
						</div>
						<?php echo form_close() ?>
						<?php
					}
					?>
					<?php
					if ($detail)
					{
						?>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-dot-circle-o fcgreen mr-1"></i> Nomor Surat Tugas</span>
							<div class="card p-2 mt-1">
								<span class="fcgrey fs14"><a class="open-st fw400" style="cursor: pointer;color: green;"><?=$detail->nomor_st?></a></span>
							</div>
						</div>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-building-o fcgreen mr-1"></i> Satuan Kerja</span>
							<div class="card p-2 mt-1">
								<span class="fcgrey fs14"><?=$detail->pelaksana?></span>
							</div>
						</div>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fas fa-tags fcgreen mr-1 fs12"></i> Tipe Penugasan</span>
							<div class="card p-2 mt-1">
								<span class="fcgrey fs14"><?=$detail->tipe_pengawasan?> - <?=$detail->sub_tipe_pengawasan?></span>
							</div>
						</div>
						<div class="col-sm-12">
							<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1"></i> Rincian Kegiatan</span>
							<div class="card width-available box-border mt-1">
								<div class="card-header pd0">
									<div class="row m-0">
										<div class="col-sm-12">
											<button class="btn btn-link width-available pd0 fs14 content-list" type="button" style="text-align: left;">
												<div class="row mt-2">
													<div class="col-sm-12">
														<span class="fcgrey fw800">Tugas :</span>
														<span class="fcgrey fw200"><?=$detail->tugas?></span>
													</div>
												</div>
											</button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php
					}
					?>
					<div class="col-sm-12">
						<span class="fw800 fs14"><i class="fas fa-history fcgreen mr-1 fs12"></i> Histori Pengajuan SPJ Non Perjadin</span>
						<div class="card shadow-none box-border p-0 mt-1" style="max-height: 400px;overflow: auto;">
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
						<div class="card shadow-none box-border direct-chat direct-chat-primary">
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
							<div class="card-footer">
								<div class="input-group">
									<input type="text" id="message" name="message" placeholder="Masukan komentar anda disini ..." class="form-control form-control-sm">
									<span class="input-group-append">
										<button type="button" id="kirim-komentar" class="btn btn-sm btn-primary">Kirim</button>
									</span>
								</div>
							</div>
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
				<h4 class="modal-title">Alasan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control" name="catatan" rows="3" placeholder="Kosongkan jika tidak ada alasan penolakan..."></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="spj_non_id" value="<?=$spj_non_id?>">
				<button onclick="return confirm('Apakah anda yakin akan mengembalikan pengajuan ini?');" class="btn btn-danger mb-2 fw800" type="submit" value="tolak" name="tolak" style="width: 100%;">Kembalikan</button>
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
				<h4 class="modal-title">Alasan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control" name="catatan" rows="3" placeholder="Kosongkan jika tidak ada alasan penolakan..."></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="spj_non_id" value="<?=$spj_non_id?>">
				<button onclick="return confirm('Apakah anda yakin akan mengembalikan pengajuan ini?');" class="btn btn-danger mb-2 fw800" type="submit" value="tolak" name="tolak_bendahara" style="width: 100%;">Kembalikan</button>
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

		// SPBY
		loadSPBy('<?=$kategori_spby?>', '<?=$spj_non_id?>');

		// SP2D
		loadSP2D('<?=$kategori_spby?>', '<?=$spj_non_id?>');

		// SPP
		loadSPP('<?=$kategori_spby?>', '<?=$spj_non_id?>');

		// SPM
		loadSPM('<?=$kategori_spby?>', '<?=$spj_non_id?>');

		// MANAGE MATA ANGGARAN
		$('body').on('click', '.add-anggaran', function() {
			var bcount_anggaran = Math.floor(Math.random() * 500) + 1;
			$('#space-mak').append("<div class='card p-2 mt-2 mb-0 shadow-none box-border'><input type='hidden' name='kode_sts_history[]' id='kode_sts_history_"+bcount_anggaran+"' value='<?=$status_history->kode_sts_history?>'><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_kegiatan[]', $list_kegiatan, '', '', "class='kode_kegiatan form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_output[]', $list_output, '', '', "class='kode_output form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_suboutput[]', $list_suboutput, '', '', "class='kode_suboutput form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_komponen[]', $list_komponen, '', '', "class='kode_komponen form-control form-control-sm select3' required disabled")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_subkomponen[]', $list_subkomponen, '', '', "class='kode_subkomponen form-control form-control-sm select3' required")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_akun[]', $list_akuns, '', '', "class='kode_akun form-control form-control-sm select3' required")) ?></div><div class='form-group mb-2'><?= str_replace(array("\r", "\n"), '', form_dropdown('kode_item[]', $list_item, '', '', "class='kode_item form-control form-control-sm select3' required")) ?></div><div class='form-group row mb-0'><label class='col-sm-4 mt-1 fs14'>Nilai Realisasi</label><div class='col-sm-6'><input type='text' alt='integer' name='nilai[]' class='form-control form-control-sm text-right nilai-realisasi' value='0' placeholder='Nilai Realisasi' required/></div><div class='col-sm-2'><button type='button' class='btn btn-sm btn-block btn-danger remove-anggaran' title='Hapus Pemetaan Anggaran'><i class='fa fa-trash'></i></button></div></div>");
			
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

		<?php
		if ($actions == 'bukti')
		{
			?>
			setTimeout(function(){
				$(".add-lampiran").trigger("click");
			}, 100);
			<?php
		}
		else if ($actions == 'ttd')
		{
			?>
			setTimeout(function(){
				$(".signature").trigger("click");
			}, 100);
			<?php
		}
		else if ($actions == 'ttd-penerima')
		{
			?>
			setTimeout(function(){
				$(".signature-penerima").trigger("click");
			}, 100);
			<?php
		}
		?>

		// OPEN ST
		$('.open-st').on('click', function() {
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($header->internal_id)?>',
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

    // UBAH SPJ
		$('.action-ubah').on('click', function() {
			<?php
			if ($header->kategori == 1)
			{
				?>
				var url = '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin/<?=base64_encode($spj_non_id)?>';
				<?php
			}
			else
			{
				?>
				var url = '<?php echo site_url();?>espj/transaksi/pengajuan_paket_meeting/<?=base64_encode($spj_non_id)?>';
				<?php
			}
			?>
			window.open(url, "_self");
		});

		// CETAK SPJ
		$('.action-cetak').bind('click', function(e) {
			e.preventDefault();
			<?php
			if ($header->kategori == 1)
			{
				?>
				var url = '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_cetak/<?=base64_encode($spj_non_id)?>';
				<?php
			}
			else
			{
				?>
				var url = '<?php echo site_url();?>espj/transaksi/pengajuan_paket_meeting_cetak/<?=base64_encode($spj_non_id)?>';
				<?php
			}
			?>
			window.open(url, "_blank");
		});

		// MANAGE AKUN
		$('.manage-akun').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_verifikasi_manage/<?=base64_encode($spj_non_id)?>',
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

		// DOWNLOAD DOKUMEN
		$('.action-download').bind('click', function(e) {
			e.preventDefault();
			var url = '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_download_zip/<?=base64_encode($spj_non_id)?>';
			window.open(url, "_blank");
		});

		// MONITORING BUKTI FISIK
		$('.action-bukti-fisik').bind('click', function(e) {
			e.preventDefault();
			var url = '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_monitoring_bukti/<?=base64_encode($spj_non_id)?>/<?=base64_encode('ALL')?>';
			window.open(url, "_self");
		});

		// DELETE SPJ
		$('.action-hapus').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm("Apakah anda yakin akan menghapus SPJ Non Perjadin ini?");
			if (setuju)
			{
				var url = '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_hapus/<?=base64_encode($spj_non_id)?>';
				window.open(url, "_self");
			}
		});

    // ADD LAMPIRAN
		$('.add-lampiran').on('click', function() {
			var kategori = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_lampiran/<?=base64_encode($spj_non_id)?>/'+btoa(kategori),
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
		$('.upload-spby').on('click', function() {
			var kategori = 'BUKTI SPBY';
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_lampiran_spby/<?=base64_encode($spj_non_id)?>/'+btoa(kategori),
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
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_lampiran_keuangan/<?=base64_encode($spj_non_id)?>/'+btoa(kategori_lampiran),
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
		$('.signature').bind('click', function(e) {
			e.preventDefault();
			var spj_non_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_signature/'+btoa(spj_non_id),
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

		$('.signature-penerima').bind('click', function(e) {
			e.preventDefault();
			var spj_non_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_signature_penerima/'+btoa(spj_non_id),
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

		$('body').on('change', '.ubah-bukti', function() {
			var id = $(this).attr("id");
			var jenis = $(this).val();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/change_jenis_lampiran_non/'+btoa(id)+'/'+btoa(jenis),
				dataType: 'json',
				success: function (data) {
					// alert(data);
				}
			});
		});

		$('.copy-link-spj').bind('click', function(e) {
			e.preventDefault();
			var url_value = '<?php echo site_url();?>api/espj/spj_nonperjadin_ttd/<?=base64_encode($spj_non_id)?>';
			navigator.clipboard.writeText(url_value);
			prompt('Press Ctrl + C, then Enter to copy to clipboard', url_value);
			Toast.fire({
				icon: 'success',
				title: 'Link url berhasil di copy'
			});
		});

		// SPBY
		$('body').on('click', '.simpan-spby', function() {
			var confirmSPBy = confirm("Apakah anda yakin nomor SPBy sudah benar?");
			if (confirmSPBy)
			{
				var realisasi_satker_id = $("#realisasi_satker_id").val();
				var nomor_spby 					= $("#nomor_spby").val();
				$.ajax({
					url: '<?php echo site_url(); ?>espj/transaksi/save_verifikasi_nonperjadin_spby/<?=base64_encode($spj_non_id)?>/'+btoa(realisasi_satker_id)+'/'+btoa(nomor_spby),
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
			var internal_id = '<?=$header->internal_id?>';
			var kategori    = '<?=$kategori_spby?>';
			var kode	 	= '<?=$spj_non_id?>';
			var nominal     = '<?=($tjumlah) * 1?>';
			var satker_id   = '<?=$header->satker_id?>';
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
			var internal_id = '<?=$header->internal_id?>';
			var kategori    = '<?=$kategori_spby?>';
			var kode	 	= '<?=$spj_non_id?>';
			var nominal     = '<?=($tjumlah) * 1?>';
			var satker_id   = '<?=$header->satker_id?>';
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
			var internal_id = '<?=$header->internal_id?>';
			var kategori    = '<?=$kategori_spby?>';
			var kode	 	= '<?=$spj_non_id?>';
			var nominal     = '<?=($tjumlah) * 1?>';
			var satker_id   = '<?=$header->satker_id?>';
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
			var internal_id = '<?=$header->internal_id?>';
			var kategori    = '<?=$kategori_spby?>';
			var kode	 	= '<?=$spj_non_id?>';
			var nominal     = '<?=($tjumlah) * 1?>';
			var satker_id   = '<?=$header->satker_id?>';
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

		$('body').on('click', '.save-penerima', function() {
			var penerima = $("#penerima").val();
			if (penerima == '')
			{
				alert("Penerima uang belum dipilih");
			}
			else
			{
				var confirmTTD = confirm("Apakah anda yakin penerima uang sudah benar?");
				if (confirmTTD)
				{
					$.ajax({
						url: '<?php echo site_url(); ?>espj/transaksi/save_spj_nonperjadin_penerima',
						type: "POST",
						dataType: 'json',
						data: {"spj_non_id" : "<?=$spj_non_id?>", "penerima" : penerima},
						success: function(dt) {
							Toast.fire({
								icon: dt.status,
								title: dt.msg
							});
							if (dt.status == 'success')
							{
								location.reload();
							}
						}
					});
				}
			}
		});

		$('body').on('click', '.verifikasi', function() {
			var confirmVerifikasi = confirm("Apakah anda yakin sudah selesai diverifikasi?");
			if (confirmVerifikasi)
			{
				save_status_verifikasi('<?=$spj_non_id?>', 1);
			}
		});

		$('body').on('click', '.unverifikasi', function() {
			var confirmVerifikasi = confirm("Apakah anda yakin akan diverifikasi ulang?");
			if (confirmVerifikasi)
			{
				save_status_verifikasi('<?=$spj_non_id?>', 0);
			}
		});

		$('.add-note-ppk').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_catatan_ppk/<?=base64_encode($spj_non_id)?>',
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

		$('.add-note-bendahara').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_nonperjadin_catatan_bendahara/<?=base64_encode($spj_non_id)?>',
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

		// KOMENTAR
		$('body').on('click', '#kirim-komentar', function() {
			var spj_non_id  = '<?=$spj_non_id?>';
			var message     = $('#message').val();
			if (message.trim() == '')
			{
				$('#message').focus();
			}
			else
			{
				$.ajax({
					url: '<?php echo site_url(); ?>espj/transaksi/save_spj_nonperjadin_komentar',
					type: "POST",
					dataType: 'json',
					data: {"spj_non_id" : spj_non_id, "message" : message},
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

		loadKomentar();
		loadKomentarJumlah();

		function loadKomentar()
		{
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/komentar_nonperjadin_list/<?=base64_encode($spj_non_id)?>',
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
				url: '<?php echo site_url();?>espj/transaksi/komentar_nonperjadin_jumlah/<?=base64_encode($spj_non_id)?>',
				dataType: 'json',
				success: function (data) {
					setTimeout(function(){
						$('#jumlah-komentar').html(data.jumlah);
					}, 500);
				}
			});
		}

		function save_status_verifikasi(spj_non_id, status)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>espj/transaksi/update_verifikasi_nonperjadin',
				type: "POST",
				dataType: 'json',
				data: {"spj_non_id" : spj_non_id, "status" : status},
				success: function(dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
					if (dt.status == 'success')
					{
						location.reload();
					}
				}
			});
		}
	});
</script>
