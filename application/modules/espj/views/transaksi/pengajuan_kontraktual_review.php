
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
    .fixedElement {
        position:sticky;
        top:80px;
    }
</style>
<?php
if ($this->auth->role_id() == 1) {
	$akses_manage = true;
} else {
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
}
?>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<section class="content ffRoboto fw200">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="fixedElement">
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
                                            <button type="button" class="btn btn-sm btn-default action-ubah" title="Ubah Kontraktual"><i class="fa fa-pencil"></i></button>
                                            <button type="button" class="btn btn-sm btn-default action-hapus" title="Hapus Kontraktual"><i class="fas fa-trash-alt fcred"></i></button>
                                            <?php
                                        }
                                        else
                                        {
                                            if ($akses_ppk && $header->status == 2 || $this->auth->role_id() == 5 && $header->status == 2 || $this->auth->role_id() == 14 && $header->status == 2)
                                            {
                                                ?>
                                                <button type="button" class="btn btn-sm btn-default action-ubah" title="Ubah Kontraktual"><i class="fa fa-pencil"></i></button>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                        <div class="card-body fs14 content-list pb-0" style="overflow: auto;">
                            <div class="row">
                                <div class="col-sm-6">
                                    <table class="table table-sm table-bordered">
                                        <tr style="background: beige;">
                                            <td align="center" colspan="3" class="fw800">INFORMASI PENGAJUAN</td>
                                        </tr>
                                        <tr>
                                            <td width="40%">Tahun Anggaran</td>
                                            <td width="1%">:</td>
                                            <td><?=$header->tahun_anggaran?></td>
                                        </tr>
                                        <tr>
                                            <td>Jenis Belanja</td>
                                            <td>:</td>
                                            <td><?=$header->jenis_belanja?></td>
                                        </tr>
                                        <tr>
                                            <td>Nomor Kontrak</td>
                                            <td>:</td>
                                            <td><?=$header->nomor_kontrak?></td>
                                        </tr>
                                        <tr>
                                            <td>Tanggal Kontrak</td>
                                            <td>:</td>
                                            <td><?=tanggal2($header->tanggal_kontrak)?></td>
                                        </tr>
                                        <tr>
                                            <td>Uraian Kontrak</td>
                                            <td>:</td>
                                            <td><?=$header->uraian_kontrak?></td>
                                        </tr>
                                        <tr>
                                            <td>Tanggal Mulai Kontrak</td>
                                            <td>:</td>
                                            <td><?=tanggal2($header->tanggal_mulai_kontrak)?></td>
                                        </tr>
                                        <tr>
                                            <td>Tanggal Selesai Kontrak</td>
                                            <td>:</td>
                                            <td><?=tanggal2($header->tanggal_selesai_kontrak)?></td>
                                        </tr>
                                        <tr>
                                            <td>Jangka Waktu Pelaksanaan</td>
                                            <td>:</td>
                                            <td><?=$header->jangka_waktu?> Hari</td>
                                        </tr>
                                        <tr>
                                            <td>Nilai Kontrak</td>
                                            <td>:</td>
                                            <td><?=rupiah2($header->nilai_kontrak)?></td>
                                        </tr>
                                        <tr>
                                            <td>Cara Pembayaran</td>
                                            <td>:</td>
                                            <td><?php if ($header->cara_pembayaran == 1) { echo 'Sekaligus'; } else { echo 'Termin'; } ?></td>
                                        </tr>
                                        <tr>
                                            <td>No BAST/BAPP</td>
                                            <td>:</td>
                                            <td>
												<?php
												if ($detail_bast) {
													foreach ($detail_bast as $row_bast) {
														?>
														<?=$row_bast->nomor?><br>
														<?php
													}
												} else {
													echo '-';
												}
												?>
											</td>
                                        </tr>
                                        <tr>
                                            <td>Tanggal BAST/BAPP</td>
                                            <td>:</td>
                                            <td>
												<?php
												if ($detail_bast) {
													foreach ($detail_bast as $row_bast) {
														?>
														<?=tanggal2($row_bast->tanggal)?><br>
														<?php
													}
												} else {
													echo '-';
												}
												?>
											</td>
                                        </tr>
                                        <tr>
                                            <td>No BAP</td>
                                            <td>:</td>
                                            <td>
												<?php
												if ($detail_bap) {
													foreach ($detail_bap as $row_bap) {
														?>
														<?=$row_bap->nomor?><br>
														<?php
													}
												} else {
													echo '-';
												}
												?>
											</td>
                                        </tr>
                                        <tr>
                                            <td>Tanggal BAP</td>
                                            <td>:</td>
                                            <td>
											<?php
												if ($detail_bap) {
													foreach ($detail_bap as $row_bap) {
														?>
														<?=tanggal2($row_bap->tanggal)?><br>
														<?php
													}
												} else {
													echo '-';
												}
												?>
											</td>
                                        </tr>
                                        <tr>
                                            <td>MAK</td>
                                            <td>:</td>
                                            <td><?=$header->mak?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-sm-6">
                                    <div class="row">
                                        <table class="table table-sm table-bordered" width="100%">
                                            <tr style="background: beige;">
                                                <td align="center" colspan="8" class="fw800">INFORMASI SUPPLIER</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" width="40%">Nama Supplier</td>
                                                <td align="center" width="1%">:</td>
                                                <td colspan="6"><?=$header->supplier_nama?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">NPWP Supplier</td>
                                                <td align="center">:</td>
                                                <td colspan="5"><?=$header->supplier_npwp?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">Alamat Supplier</td>
                                                <td align="center">:</td>
                                                <td colspan="5"><?=$header->supplier_alamat?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">Nama Bank Supplier</td>
                                                <td align="center">:</td>
                                                <td colspan="5"><?=$header->supplier_bank_nama?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">No. Rekening Supplier</td>
                                                <td align="center">:</td>
                                                <td colspan="5"><?=$header->supplier_bank_rek?></td>
                                            </tr>
                                        </table>
                                        <table class="table table-sm table-bordered" width="100%">
                                            <tr style="background: beige;">
                                                <td align="center" colspan="8" class="fw800">INFORMASI ADENDUM</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" width="40%">Nama Kontrak</td>
                                                <td align="center" width="1%">:</td>
                                                <td colspan="6"><?=$header->nama_adendum?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">Nomor Adendum Kontrak</td>
                                                <td align="center">:</td>
                                                <td colspan="5"><?=$header->nomor_adendum?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">Tanggal Adendum Kontrak</td>
                                                <td align="center">:</td>
                                                <td colspan="5"><?=tanggal2($header->tanggal_adendum_kontrak)?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">Waktu Pelaksanaan Adendum</td>
                                                <td align="center">:</td>
                                                <td colspan="5"><?=tanggal2($header->tanggal_adendum_pelaksanaan)?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">Nilai Adendum</td>
                                                <td align="center">:</td>
                                                <td colspan="5"><?=rupiah2($header->nilai_adendum)?></td>
                                            </tr>
                                        </table>
                                        <table class="table table-sm table-bordered" width="100%">
                                            <tr style="background: beige;">
                                                <td align="center" colspan="8" class="fw800">PEGAWAI YANG MENGAJUKAN</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" width="40%">NIP</td>
                                                <td align="center" width="1%">:</td>
                                                <td colspan="6"><?=$header->pegawai_nip?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">Nama</td>
                                                <td align="center">:</td>
                                                <td colspan="5"><?=$header->pegawai_nama?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <table class="table table-sm table-bordered" width="100%">
                                        <tr style="background: beige;">
                                            <td align="center" colspan="10" class="fw800">INFORMASI RINCIAN BIAYA</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" width="10%">Nomor SPP</td>
                                            <td align="center" width="1%">:</td>
                                            <td colspan="7"><?=$header->nomor_spp?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Tanggal SPP</td>
                                            <td align="center" width="1%">:</td>
                                            <td colspan="7"><?=tanggal($header->tanggal_spp)?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Jenis SPP</td>
                                            <td align="center" width="1%">:</td>
                                            <td colspan="7">
                                                <?=$header->kode_spp?> - <?=$header->nama_spp?><br>
                                                <?=$header->kode_spp_sub?> - <?=$header->nama_spp_sub?><br>
                                                <?=$header->kode_spp_sub_detail?> - <?=$header->nama_spp_sub_detail?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Uraian SPP</td>
                                            <td align="center" width="1%">:</td>
                                            <td colspan="7"><?=$header->uraian_spp?></td>
                                        </tr>
                                        <tr style="background: beige;">
                                            <td align="center" colspan="10" class="fw800">INFORMASI RINCIAN AKUN PENGELUARAN</td>
                                        </tr>
                                        <?php
                                        $tpengeluaran = 0;
                                        foreach ($detail_pengeluaran as $row_pengeluaran) {
                                            $tpengeluaran += $row_pengeluaran->nominal;
                                            ?>
                                                <tr>
                                                <td colspan="8">
                                                    <?=$row_pengeluaran->nomor?> - <?=$row_pengeluaran->akun_nama?>
                                                </td>
                                                <td colspan="2" align="right" class="fw800"><?=rupiah2($row_pengeluaran->nominal)?></td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                        <tr>
                                            <td colspan="7" width="60%">&nbsp;</td>
                                            <td align="center" class="fw800">Jumlah Pengeluaran</td>
                                            <td colspan="2" align="right" class="fw800 ffSystemUi"><?=rupiah2($tpengeluaran)?></td>
                                        </tr>
                                        <tr style="background: beige;">
                                            <td align="center" colspan="10" class="fw800">INFORMASI RINCIAN AKUN POTONGAN</td>
                                        </tr>
                                        <?php
                                        $tpotongan = 0;
                                        foreach ($detail_potongan as $row_potongan) {
                                            $tpotongan += $row_potongan->nominal;
                                            ?>
                                            <tr>
                                                <td colspan="8">
                                                    <?=$row_potongan->nomor?> - <?=$row_potongan->akun_nama?>
                                                </td>
                                                <td colspan="2" align="right" class="fw800"><?=rupiah2($row_potongan->nominal)?></td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                        <tr>
                                            <td colspan="7" rowspan="3">&nbsp;</td>
                                            <td align="center" class="fw800">Jumlah Potongan</td>
                                            <td colspan="2" align="right" class="fw800 ffSystemUi"><?=rupiah2($tpotongan)?></td>
                                        </tr>
                                        <?php
                                        $jenis_pajak = json_decode($header->pajak_jenis);
                                        ?>
                                        <tr>
                                            <td align="center" colspan="3" style="background: beige;">Total Pembayaran</td>
                                        </tr>
                                        <tr>
                                            <td align="center" class="align-middle" colspan="3">
                                                <h4 class="mb-0 ffSystemUi text-success fw800">Rp. <?=rupiah2($tpengeluaran - $tpotongan)?></h4>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="row">
                    <div class="col-sm-12">
						<span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
						<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;display: flow-root;">
							<span class="fcgrey fs14 float-left">Nominal Potongan</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($tpotongan)?></span>
							<br>
							<span class="fcgrey fs14 float-left">Nominal Biaya</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($tpengeluaran)?></span>
						</div>
						<div class="card p-2 mb-2" style="border: 1px dashed green;background: aliceblue;box-shadow: none;">
							<span class="fcgreen" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b class="float-right"><?=rupiah2($tpengeluaran - $tpotongan)?></b></span>
						</div>
					</div>
                    <?php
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
                    ?>
					<div class="col-sm-12 mt-2">
						<span class="fw800 fs14"><i class="fa fa-file-alt fcgreen mr-1 fs12"></i> Lampiran Bukti Dukung</span>
						<?php
						if ($detail_bukti) {
							echo '<ul class="products-list ul-attachment">';
							foreach ($detail_bukti as $row) {
								?>
								<li class="item item-attachment fs14">
									<div class="product-img item-attachment-label"><?=strtoupper(strtolower($row->file_tipe))?></div>
									<div class="product-info item-attachment-info" id="product-info">
										<a href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
										<br>
										<span class="item-attachment-time">
											<?=$row->kategori?>
											<?php
											if ($akses_manage) {
												?>
												<a href="<?=site_url().'espj/transaksi/pengajuan_kontraktual_hapus_bukti/'.base64_encode($spj_kontraktual_id).'/'.base64_encode($row->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a>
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
							<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2 border mb-2 mt-1"><i class="fa fa-warning mr-2"></i>Belum ada lampiran</h6>
							<?php
						}
						?>
						<?php
                        if ($akses_manage) {
                            ?>
                            <div class="row">
                                <div class="col-sm-12">
                                    <button type="button" class="btn btn-block btn-default btn-sm mb-2 bukti-keuangan" id="BUKTI KONTRAKTUAL"><i class="fa fa-upload"></i><br>Upload Bukti Dukung Kontraktual</button>
                                </div>
                            </div>
                            <?php
						}
						?>
					</div>
					<?php echo form_close() ?>
				</div>
			</div>
		</div>
	</div>
</section>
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

		loadSPBy('<?=$kategori_spby?>', '<?=$spj_kontraktual_id?>');
		loadSP2D('<?=$kategori_sp2d?>', '<?=$spj_kontraktual_id?>');
		loadSPP('<?=$kategori_spp?>', '<?=$spj_kontraktual_id?>');
		loadSPM('<?=$kategori_spm?>', '<?=$spj_kontraktual_id?>');

        // UBAH SPJ
		$('.action-ubah').on('click', function() {
			var url = '<?php echo site_url();?>espj/transaksi/pengajuan_kontraktual/<?=base64_encode($spj_kontraktual_id)?>';
			window.open(url, "_self");
		});

		// DELETE SPJ
		$('.action-hapus').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm("Apakah anda yakin akan menghapus SPJ Belanja ini?");
			if (setuju)
			{
				var url = '<?php echo site_url();?>espj/transaksi/pengajuan_kontraktual_hapus/<?=base64_encode($spj_kontraktual_id)?>';
				window.open(url, "_self");
			}
		});

		// UPLOAD BUKTI BAYAR, KUITANSI, PAJAK
		$('body').on('click', '.bukti-keuangan', function() {
			var kategori_lampiran = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_kontraktual_lampiran/<?=base64_encode($spj_kontraktual_id)?>/'+btoa(kategori_lampiran),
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

		$('body').on('click', '.manage-spby', function() {
			var internal_id = '<?=$header->internal_id?>';
			var kategori    = '<?=$kategori_spby?>';
			var kode	 	= '<?=$spj_kontraktual_id?>';
			var nominal     = '<?=($tpengeluaran - $tpotongan) * 1?>';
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
			var kategori    = '<?=$kategori_sp2d?>';
			var kode	 	= '<?=$spj_kontraktual_id?>';
			var nominal     = '<?=($tpengeluaran - $tpotongan) * 1?>';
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
			var kategori    = '<?=$kategori_spp?>';
			var kode	 	= '<?=$spj_kontraktual_id?>';
			var nominal     = '<?=($tpengeluaran - $tpotongan) * 1?>';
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
			var kategori    = '<?=$kategori_spm?>';
			var kode	 	= '<?=$spj_kontraktual_id?>';
			var nominal     = '<?=($tpengeluaran - $tpotongan) * 1?>';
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
	});
</script>
