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
	.ribbon {
		background: #3949ab;
		color: white;
		font-weight: 800;
		font-size: 12px;
		padding: 3px 10px;
		border-radius: 6px 0px 0px 0px;
		margin-left: -8px;
		display: inherit;
	}
	.ribbon-second {
		color: white;
		font-weight: 800;
		font-size: 12px;
		padding: 3px 10px;
		border-radius: 0px 0px 0px 0px;
		margin-left: -4px;
		display: inherit;
	}
	.ribbon-third {
		color: #28a745;
		background: #ececec;
		font-size: 12px;
		padding: 3px 10px;
		border-radius: 0px 0px 10px 0px;
		margin-left: -5px;
		display: inherit;
	}
  .ribbon-right {
		float: right;
		color: #3949ab;
		padding: 3px 10px;
    border-radius: 0px 4px 0px 10px;
    margin-right: -8px;
		display: inherit;
		font-size: 12px;
		background: aliceblue;
	}
  .ribbon-bottom {
    width: fit-content;
    padding: 3px 10px;
    background: aliceblue;
    margin-bottom: 8px;
    display: inline-flex;
    border: 1px dashed grey;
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
		vertical-align: middle;
	}
	.alert-warning {
		-webkit-animation: warning 1000ms infinite;
		-moz-animation: warning 1000ms infinite;
		-o-animation: warning 1000ms infinite;
		animation: warning 1000ms infinite;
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
	.card-primary.card-outline-tabs>.card-header a.active {
		color: #212529;
		border-top: 3px solid #212529;
		font-weight: 800;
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
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	dl, ol, ul {
		padding-left: 1rem;
		margin-top: 0;
		margin-bottom: 0.5rem;
	}
	.datepicker-dropdown {
		margin-top: 58px;
	}
	.dnone {
		display: none;
	}
  .cpointer {
    cursor:pointer;
  }
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
        		<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
				<div class="card">
				<div class="card-header">
					<h3 class="card-title fs14"><i class="fa fa-info-circle mr-1"></i> Harap isi data di bawah ini dengan benar.</h3>
				</div>
				<div class="card-body fs14 content-list">
					<div class="form-group row mb-3">
					<label class="col-sm-2">Tahun Anggaran</label>
					<div class="col-sm-2">
						<?= form_dropdown('tahun_anggaran', $list_tahun_anggaran, set_value('tahun_anggaran', isset($default['tahun_anggaran']) ? $default['tahun_anggaran'] : $tahun_anggaran), '', "id='tahun_anggaran' class='form-control form-control-sm' style='width: 100%;' required") ?>
					</div>
					</div>
					<div class="form-group row mb-3">
					<label class="col-sm-2">Yang Mengajukan</label>
					<div class="col-sm-4">
						<?= form_dropdown('pegawai_id', $list_pegawai, set_value('pegawai_id', isset($default['pegawai_id']) ? $default['pegawai_id'] : $pegawai_id), '', "id='pegawai_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
					</div>
									<div class="col-sm-5">
						<?= form_dropdown('satker_id', $list_satker, set_value('satker_id', isset($default['satker_id']) ? $default['satker_id'] : $satker_id), '', "id='satker_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
					</div>
					</div>
								<div class="form-group row mb-3">
					<label class="col-sm-2">Kuitansi/Invoice</label>
					<div class="col-sm-3">
										<div class="input-group date" id="tanggal_kuitansi" data-target-input="nearest">
											<input type="text" name="tanggal_kuitansi" value="<?=$detail->tanggal_kuitansi?>" class="form-control form-control-sm datetimepicker-input tanggal_kuitansi" data-target="#tanggal_kuitansi" placeholder="Pilih tanggal kuitansi"/>
											<div class="input-group-append" data-target="#tanggal_kuitansi" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
											</div>
										</div>
					</div>
									<div class="col-sm-5">
										<input type="text" name="nomor_kuitansi" id="nomor_kuitansi" class="form-control form-control-sm" value="<?=$detail->nomor_kuitansi?>" placeholder="Masukan nomor sesuai yang tertera pada kuitansi/invoice"/>
					</div>
					</div>
								<div class="form-group row mb-3">
					<label class="col-sm-2">Supplier</label>
					<div class="col-sm-3">
										<?= form_dropdown('supplier_id', $list_supplier, set_value('supplier_id', isset($default['supplier_id']) ? $default['supplier_id'] : $detail->supplier_id), '', "id='supplier_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;'") ?>
					</div>
					</div>
								<div class="form-group row mb-3">
									<div class="col-sm-2">&nbsp;</div>
									<div class="col-sm-3">
										<input type="text" name="supplier_nama_alias" id="supplier_nama_alias" class="form-control form-control-sm" value="<?=$detail->supplier_nama_alias?>" placeholder="Nama Supplier" <?php if ($detail->supplier_id != 0) { echo "readonly"; }?>/>
									</div>
									<div class="col-sm-4">
										<input type="text" name="supplier_nama_perusahaan" id="supplier_nama_perusahaan" class="form-control form-control-sm" value="<?=$detail->supplier_nama_perusahaan?>" placeholder="Nama Perusahaan" <?php if ($detail->supplier_id != 0) { echo "readonly"; }?>/>
									</div>
									<div class="col-sm-3">
										<input type="text" name="supplier_npwp" id="supplier_npwp" class="form-control form-control-sm" value="<?=$detail->supplier_npwp?>" placeholder="Nomor NPWP" <?php if ($detail->supplier_id != 0) { echo "readonly"; }?>/>
									</div>
								</div>
								<div class="form-group row mb-3">
									<label class="col-sm-2">Jenis Belanja</label>
									<div class="col-sm-3">
										<?= form_dropdown('jenis_belanja_id', $list_jenis_belanja, set_value('jenis_belanja_id', isset($default['jenis_belanja_id']) ? $default['jenis_belanja_id'] : $detail->jenis_belanja_id), '', "id='jenis_belanja_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
									</div>
									<div class="col-sm-4">
										<?= form_dropdown('jenis_belanja_sub_id', $list_jenis_belanja_sub, set_value('jenis_belanja_sub_id', isset($default['jenis_belanja_sub_id']) ? $default['jenis_belanja_sub_id'] : $detail->jenis_belanja_sub_id), '', "id='jenis_belanja_sub_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
									</div>
									<div class="col-sm-3">
										<?= form_dropdown('jenis_belanja_sub_detail_id', $list_jenis_belanja_sub_detail, set_value('jenis_belanja_sub_detail_id', isset($default['jenis_belanja_sub_detail_id']) ? $default['jenis_belanja_sub_detail_id'] : $detail->jenis_belanja_sub_detail_id), '', "id='jenis_belanja_sub_detail_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
									</div>
								</div>
								<div class="form-group row mb-3">
									<label class="col-sm-2">PPK</label>
									<div class="col-sm-3">
										<?php
										if ($detail->ppk_id != '')
										{
											$disabled_ppk = 'disabled';
										}
										else
										{
											$disabled_ppk = '';
										}
										?>
										<?= str_replace(array("\r", "\n"), '', form_dropdown('ppk_list_id', $list_ppk, $detail->ppk_id, '', "id='ppk_list_id' class='form-control form-control-sm select2' style='width:100%;' required $disabled_ppk")) ?>
										<input type="hidden" name="ppk_id" id="ppk_id" value="<?=$detail->ppk_id?>"/>
									</div>
								</div>
								<div class="form-group row mb-3">
									<label class="col-sm-2">Referensi Kegiatan</label>
									<div class="col-sm-5">
										<input type="text" name="surat_tugas" id="nomor_st" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->nomor_st; } else { echo $nomor_st; } ?>" placeholder="Silahkan masukan referensi nomor Surat Tugas"/>
									</div>
									<div class="col-sm-2">
										<button type="button" id="cari-st" class="btn btn-sm btn-default"><img id="loading-st" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Cari</button>
									</div>
								</div>
								<div id="space-st"></div>
								<div class="form-group mb-3 p-2" style="background: #e2e2e2;text-align: center;">
									<div class="custom-control custom-checkbox">
										<input class="custom-control-input cpointer" name="pajak_unsur" value="1" type="checkbox" id="unsur-pajak" <?php if ($detail->pajak_unsur == 1) { echo "checked"; } ?>>
										<label for="unsur-pajak" class="custom-control-label cpointer">Unsur Perpajakan</label>
									</div>
								</div>
					<div class="row <?php if ($detail->pajak_unsur == 0) { echo "dnone"; } ?>" id="space-pajak">
					<div class="col-sm-12">
						<h5 class="fw800 fs14 p-2" style="background: beige;"><u>A. Dasar Pengenaan Pajak (DPP)</u></h5>
						<div class="form-group">
						<div class="row">
							<div class="col-sm-4">
							<input type="text" id="pajak_dpp" name="pajak_dpp" alt="integer" class="form-control form-control-sm" value="<?=$detail->pajak_dpp * 1?>" placeholder="Rp. xxx.xxx.xxx">
							</div>
						</div>
						</div>
					</div>
					<div class="col-sm-12">
						<h5 class="fw800 fs14 p-2" style="background: beige;">
						<u>B. Jenis Pajak <i>(PPN, PPh 21, 22, 23, 4 ayat(2))</i></u>
						<span class="float-right"><button type="button" id="add-pajak" class="btn btn-xs" title="Tambah Jenis Pajak" style="margin-top: -3px;"><i class="fa fa-plus"></i></button></span>
						</h5>
						<div class="table-responsive" id="form-pajak" style="width: 100%;">
						<table class="table table-bordered table-sm">
							<?php
							$jenis_pajak = json_decode($detail->pajak_jenis);
							if ($jenis_pajak)
							{
							$no = 1;
							foreach ($jenis_pajak as $key => $value)
							{
								?>
								<tr>
								<td width="25%"><?=str_replace(array("\r", "\n"),'',form_dropdown('jenis_pajak_id[]',$list_jenis_pajak,$value->jenis_pajak_id,'', "id='jenis_pajak_id_$no' data-label='$no' class='form-control form-control-sm select2 binput1 get-pajak-result' style='width:100%;'"))?></td>
															<td width="20%"><input type="text" id="jenis_pajak_tarif_<?=$no?>" data-label="<?=$no?>" name="jenis_pajak_tarif[]" value="<?=$value->jenis_pajak_tarif?>" class="form-control form-control-sm tarif-pajak" placeholder="(%) Persentase Tarif"></td>
								<td><input type="text" alt="integer" id="jenis_pajak_nominal_<?=$no?>" name="jenis_pajak_nominal[]" value="<?=$value->jenis_pajak_nominal * 1?>" class="form-control form-control-sm jumlah-pajak" placeholder="(%) Jenis Pajak x DPP"></td>
								<td align="center" width="1%"><a class="btn btn-sm btn-danger delete-pajak" href="#"><i class="fa fa-times"></i></a></td>
								</tr>
								<?php
								$no++;
							}
							}
							else
							{
							?>
							<tr>
								<td width="25%"><?=str_replace(array("\r", "\n"),'',form_dropdown('jenis_pajak_id[]',$list_jenis_pajak,'','', "id='jenis_pajak_id_0' class='form-control form-control-sm select2 binput1 get-pajak' style='width:100%;'"))?></td>
														<td width="20%"><input type="text" id="jenis_pajak_tarif_0" data-label="0" name="jenis_pajak_tarif[]" value="" class="form-control form-control-sm tarif-pajak" placeholder="(%) Persentase Tarif"></td>
								<td><input type="text" alt="integer" id="jenis_pajak_nominal_0" name="jenis_pajak_nominal[]" value="" class="form-control form-control-sm jumlah-pajak" placeholder="(%) Jenis Pajak x DPP"></td>
								<td align="center" width="1%"><a class="btn btn-sm btn-danger delete-pajak" href="#"><i class="fa fa-times"></i></a></td>
							</tr>
							<?php
							}
							?>

							<tr>
													<td width="25%" align="center" class="fw800" colspan="2">Total Perhitungan Pajak</td>
							<td><input type="text" alt="integer" id="pajak_nominal" name="pajak_nominal" value="<?=$detail->pajak_nominal * 1?>" class="form-control form-control-sm" placeholder="Rp. xxx.xxx.xxx" readonly></td>
							<td align="center" width="1%">&nbsp;</td>
							</tr>
						</table>
						</div>
					</div>
					</div>
					<div class="form-group row mb-3">
					<label class="col-sm-2">Uraian SPJ</label>
					<div class="col-sm-10">
						<textarea type="text" class="form-control form-control-sm" id="uraian" name="uraian" placeholder="Uraian SPJ" rows="5"><?=$detail->uraian?></textarea>
					</div>
					</div>
					<div class="form-group row mb-3">
					<div class="col-sm-12">
										<h6 class="header-bluesky fs14">KOMPONEN BIAYA PAKET MEETING <span class="action-add float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
									</div>
					<div class="col-sm-12 mt-2" style="overflow:auto;">
						<div id="form-paket-meeting">
						<table class="table table-sm table-bordered m-0 mb-0" width="100%">
							<tr>
							<td align="center" width="1%">No</td>
							<td align="center" width="15%">Kategori</td>
							<td align="center" width="5%">Pax</td>
							<td align="center" width="10%">Harga</td>
													<td align="center" width="5%">Hari</td>
							<td align="center" width="10%">Jumlah</td>
							<td align="center" width="20%">Keterangan</td>
							<td width="1%">Aksi</td>
							</tr>
							<?php
							$no = 1;
							$subtotal = 0;
							foreach ($detail_rinci as $row)
							{
							$subtotal += $row->jumlah;
							?>
							<tr>
								<td class="countrow-paket-meeting" align="center" width="1%"><?=$no++?>.</td>
								<td><input type="hidden" name="spj_non_detail_id[]" value="<?=$row->id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('kategori[]', $list_spj_kategori, $row->kategori, '', "id='spj-kategori-$row->id' class='form-control form-control-sm' style='width:100%;' required")) ?></td>
								<td><input type="text" alt="integer" name="kuantitas[]" id="hari-harian-<?=$row->id?>" value="<?=$row->kuantitas * 1?>" class="form-control form-control-sm hari-harian" placeholder="Hari" required/></td>
								<td><input type="text" alt="integer" name="harga[]" id="biaya-harian-<?=$row->id?>" value="<?=$row->harga * 1?>" class="form-control form-control-sm biaya-harian" placeholder="Biaya / Harga" required/></td>
														<td><input type="text" alt="integer" name="hari[]" id="jumlah-hari-<?=$row->id?>" value="<?=$row->hari * 1?>" class="form-control form-control-sm jumlah-hari" placeholder="Hari" required/></td>
								<td><input type="text" alt="integer" name="jumlah[]" id="jumlah-harian-<?=$row->id?>" value="<?=$row->jumlah * 1?>" class="form-control form-control-sm jumlah-harian" placeholder="Jumlah" readonly required/></td>
								<td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/></td>
								<td width="1%"><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
							</tr>
							<?php
							}
							?>
							<tfoot>
							<tr>
								<td colspan="5" align="center" class="tvalign">Total</td>
								<td><input type="text" class="form-control form-control-sm total" id="total-harian" value="<?=$subtotal?>" alt="integer" readonly></td>
								<td >&nbsp;</td>
								<td >&nbsp;</td>
							</tr>
							</tfoot>
						</table>
						</div>
					</div>
					</div>
								<?php
								if (!$detail)
								{
									?>
									<div class="form-group mb-3 p-2" style="background: #e2e2e2;text-align: center;">
						<h4 class="fs14 fw800 mb-0">Bukti Lampiran</h4>
						</div>
						<div class="form-group row mb-3">
						<div class="col-sm-12">
										<div class="file-loading">
											<input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
										</div>
									</div>
						</div>
						<div class="form-group row mb-3">
						<label class="col-sm-2">Jenis Lampiran</label>
						<div class="col-sm-2">
							<?= form_dropdown('jenis_lampiran', $list_jenis_lampiran, set_value('jenis_lampiran', isset($default['jenis_lampiran']) ? $default['jenis_lampiran'] : '1'), '', "id='jenis_lampiran' class='form-control form-control-sm' style='width: 100%;margin-top: -5px;'") ?>
						</div>
						</div>
						<div class="form-group row mb-3">
						<label class="col-sm-2">Keterangan Lampiran</label>
						<div class="col-sm-10">
							<textarea type="text" class="form-control form-control-sm" name="keterangan_lampiran" id="keterangan_lampiran" placeholder="Kosongkan jika tidak ada keterangan..."></textarea>
						</div>
						</div>
									<?php
								}
								?>
				</div>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="row">
				<div class="col-sm-12">
					<span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
					<div class="card p-2 mt-1" style="border: 1px dashed green;background: aliceblue;">
					<span class="fcgreen fs20" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b id="grandtotal" class="float-right"><?=rupiah2($detail_rinci[0]->jumlah * 1)?></b></span>
					</div>
				</div>
				<input type="hidden" name="spj_non_id" value="<?=$detail->id?>"/>
							<input type="hidden" name="kategori_nonspj" value="2"/>
							<?php
							if ($detail)
							{
								?>
								<div class="col-sm-6">
						<a href="<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/<?=base64_encode($detail->id)?>" class="btn btn-default fw800 mb-3" style="width: 100%;">Kembali</a>
					</div>
								<div class="col-sm-6">
						<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-secondary alert-warning fw800 mb-3" type="submit" value="simpan" name="simpan" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Simpan</button>
					</div>
								<?php
							}
							else
							{
								?>
								<div class="col-sm-12">
						<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-secondary alert-warning fw800 mb-3" type="submit" value="simpan" name="simpan" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Simpan & Lanjut Review</button>
					</div>
								<?php
							}
							?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close() ?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		<?php
		if ($detail->internal_id != 0 || $nomor_st != '')
		{
			?>
			getSuratTugas();
			<?php
		}
		?>
		$('input[type="text"]').setMask();

		$('#tanggal_kuitansi').datetimepicker({
			format: 'Y-MM-DD'
		});

    	$('body').on('change', '#pegawai_id', function() {
			var pegawai_id = $(this).val();
			getPegawai(pegawai_id);
		});

		$('body').on('change', '#supplier_id', function() {
			var supplier_id = $(this).val();
			getSupplier(supplier_id);
		});

    	$('body').on('change', '#jenis_belanja_id', function() {
			var jenis_belanja_id = $(this).val();
			getSubBelanja(jenis_belanja_id);
			getSubDetailBelanja(null);
		});

		$('body').on('change', '#jenis_belanja_sub_id', function() {
			var jenis_belanja_sub_id = $(this).val();
			getSubDetailBelanja(jenis_belanja_sub_id);
		});

		$('body').on('change', '#jenis_belanja_sub_detail_id', function() {
			var jenis_belanja_sub_detail_id = $(this).val();
			getSubDetailPPK(jenis_belanja_sub_detail_id);
		});

		$('body').on('change', '#ppk_list_id', function() {
			var id = $(this).val();
			if (id != '')
			{
				$("#ppk_id").val(id);
			}
			else
			{
				$("#ppk_id").val(0);
			}
		});

		$('body').on('click', '#cari-st', function() {
			getSuratTugas();
		});

		$('body').on('change', '#unsur-pajak', function() {
			if(this.checked) {
				$('#space-pajak').show();
			} else {
				$('#space-pajak').hide();
			}
		});

		$('body').on('change', '.get-pajak', function() {
			var id = 0;
			var jenis_pajak_id = $('#jenis_pajak_id_0').val();
			HitungPajak(jenis_pajak_id, id);
		});

		$('body').on('change', '.get-pajak-result', function() {
			var id = $(this).attr("data-label");
			var jenis_pajak_id = $('#jenis_pajak_id_'+id).val();
			HitungPajak(jenis_pajak_id, id);
		});

		$('body').on('keyup', '.tarif-pajak', function() {
			var id = $(this).attr("data-label");
			HitungJumlahPajak(id);
		});

    	$('body').on('keyup', '.jumlah-pajak', function() {
			HitungTotalPajak();
		});

    	$('body').on('click', '#add-pajak', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-pajak table').prepend("<tr><td width='25%'><?=str_replace(array("\r", "\n"),'',form_dropdown('jenis_pajak_id[]',$list_jenis_pajak,'','', " class='form-control form-control-sm binput1' style='width:100%;'"))?></td><td width='10%'><input type='text' id='jenis_pajak_tarif_"+bcount+"' data-label='"+bcount+"' name='jenis_pajak_tarif[]' value='' class='form-control form-control-sm tarif-pajak' placeholder='(%) Persentase Tarif'></td><td><input type='text' alt='integer' id='jenis_pajak_nominal_"+bcount+"' name='jenis_pajak_nominal[]' value='' class='form-control form-control-sm jumlah-pajak' placeholder='(%) Jenis Pajak x DPP'></td><td align='center' width='1%'><a class='btn btn-sm btn-danger delete-pajak' href='#'><i class='fa fa-times'></i></a></td></tr>");
      	$('input[type="text"]').setMask();
			$('#form-pajak table tr:first').find('.binput1').attr('id','jenis_pajak_id_'+bcount);
			$("#jenis_pajak_id_"+bcount).select2();
      	$("#jenis_pajak_id_"+bcount).change(function() {
        	var jenis_pajak_id = $(this).val();
        	HitungPajak(jenis_pajak_id, bcount);
      	});
    });

    $("#form-pajak").delegate("a.delete-pajak", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-pajak table tr').length>1){
				if ( trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju==true)
					{
						trdel.closest("tr").remove();
            HitungTotalPajak();
					}
				}
				else
				{
					trdel.closest("tr").remove();
          HitungTotalPajak();
				}
			}
		});

    $('body').on('keyup', '#jumlah', function() {
      var jumlah = $(this).val();
      $("#grandtotal").html(jumlah);
      $("#harga").val(jumlah.replace(/\./g, "") * 1);
    });

    $('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-paket-meeting table').append("<tr><td class='countrow-paket-meeting' align='center' width='1%'>#</td><td><input type='hidden' name='spj_non_detail_id[]' value=''/><?= str_replace(array("\r", "\n"), '', form_dropdown('kategori[]', $list_spj_kategori, '', '', "class='form-control form-control-sm binput-spj-kategori' style='width:100%;' required")) ?></td><td><input type='text' alt='integer' name='kuantitas[]' id='hari-harian-"+bcount+"' value='' class='form-control form-control-sm hari-harian' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='harga[]' id='biaya-harian-"+bcount+"' value='' class='form-control form-control-sm biaya-harian' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='hari[]' id='jumlah-hari-"+bcount+"' value='1' class='form-control form-control-sm jumlah-hari' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-harian-"+bcount+"' value='' class='form-control form-control-sm jumlah-harian' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
      nomorCounter();
      $('input[type="text"]').setMask();
		});

		$("#form-paket-meeting").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
      if ($('#form-paket-meeting table tr').length > 1) {
        if (trdel.find('.binput-spj-kategori').val()) {
  				var setuju = confirm('Anda Yakin Menghapus Data?');
  				if (setuju == true) {
            trdel.closest("tr").remove();
            nomorCounter();
            hitungTotalHarian();
  				}
  			} else {
          trdel.closest("tr").remove();
          nomorCounter();
          hitungTotalHarian();
  			}
  		}
		});

    $('body').on('keyup', '.hari-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		$('body').on('keyup', '.jumlah-hari', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		$('body').on('keyup', '.biaya-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});
	});

  function nomorCounter()
	{
    $('#form-paket-meeting table tr td.countrow-paket-meeting').each(function(index) {
      var rowIndex = $(this).parent().index('#form-paket-meeting table tr');
      $(this).html(rowIndex+'.');
    });
	}

  // PERHITUNGAN KOMPONEN BIAYA
  function hitungHarian(id) {
		var hari_harian   = $("#hari-harian-"+id).val().replace(/\./g, "") * 1;
		var biaya_harian  = $("#biaya-harian-"+id).val().replace(/\./g, "") * 1;
		var jumlah_hari   = $("#jumlah-hari-"+id).val().replace(/\./g, "") * 1;
		var jumlah_harian = $("#jumlah-harian-"+id).val(toRp((hari_harian * biaya_harian) * jumlah_hari));
		hitungTotalHarian();
	}

	function hitungTotalHarian() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-harian');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
		}
		document.getElementById('total-harian').value=toRp(total);
		hitungTotalALL();
	}

  function hitungTotalALL() {
		var grandtotal = 0;
		var totid_ele = document.getElementsByClassName('total');
		for (var i = 0; i < totid_ele.length; ++i) {
			if (!isNaN(parseInt(totid_ele[i].value.replace(/\./g, "") * 1)) )
				grandtotal += parseInt(totid_ele[i].value.replace(/\./g, "") * 1);
		}
		$("#grandtotal").html(toRp(grandtotal));
	}

  // PERHITUNGAN PAJAK
  function HitungPajak(jenis_pajak_id, id)
  {
    if (jenis_pajak_id != '')
    {
      var dpp_nominal = $("#pajak_dpp").val().replace(/\./g, "") * 1;
      if (dpp_nominal == '' || dpp_nominal == '0')
      {
        alert("Silahkan isi nominal dasar pengenaan pajak terlebih dahulu");
        setTimeout(function() { $('input[name="pajak_dpp"]').focus() }, 100);
        $('#jenis_pajak_id_'+id).val('').change();
      }
      else
      {
        $.ajax({
          type: "POST",
          url: "<?php echo site_url('/espj/admin/get_data_jenis_pajak') ?>",
          dataType: "json",
          data: {
            jenis_pajak_id: jenis_pajak_id,
          },
          success: function(data) {
            if (data.status == 'success')
            {
              var persentase    = data.data['persentase'] * 1;
              var pajak_nominal = (dpp_nominal * persentase) / 100;
							$("#jenis_pajak_tarif_"+id).val(persentase * 1);
              $("#jenis_pajak_nominal_"+id).val(toRp(pajak_nominal));
              HitungTotalPajak();
            }
          }
        });
      }
    }
  }

	function HitungJumlahPajak(id) {
		var dpp_nominal   = $("#pajak_dpp").val().replace(/\./g, "") * 1;
		var pajak_tarif   = $("#jenis_pajak_tarif_"+id).val();
		var pajak_nominal = (dpp_nominal * pajak_tarif) / 100;
		$("#jenis_pajak_nominal_"+id).val(toRp(pajak_nominal));
		HitungTotalPajak();
	}

  function HitungTotalPajak() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-pajak');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
		}
		document.getElementById('pajak_nominal').value=toRp(total);
	}

  // GET DATA PEGAWAI
	function getPegawai(pegawai_id)
	{
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/espj/admin/get_data_pegawai') ?>",
			dataType: "json",
			data: {
				pegawai_id: pegawai_id
			},
			success: function(dt) {
				if (dt.status == 'success')
				{
          $('#satker_id').val(dt.data['inspektorat_id']).change();
				}
				else
				{
          $('#satker_id').val('').change();
				}
			},
		});
	}

	// GET DATA SUPPLIER
	function getSupplier(supplier_id)
	{
		if (supplier_id != '')
		{
			if (supplier_id == '0')
			{
				setTimeout(function() { $('input[name="supplier_nama_alias"]').focus() }, 100);
				$("#supplier_nama_alias").prop('readonly', false);
				$("#supplier_nama_perusahaan").prop('readonly', false);
				$("#supplier_npwp").prop('readonly', false);
			}
			else
			{
				$.ajax({
		      type: "POST",
		      url: "<?php echo site_url('/espj/admin/get_data_supplier') ?>",
		      dataType: "json",
		      data: {supplier_id: supplier_id},
		      success: function(dt){
		        if (dt.status == 'success')
						{
							$("#supplier_nama_alias").prop('readonly', true);
							$("#supplier_nama_perusahaan").prop('readonly', true);
							$("#supplier_npwp").prop('readonly', true);
							$("#supplier_nama_alias").val(dt.data['nama_alias']);
							$("#supplier_nama_perusahaan").val(dt.data['nama_perusahaan']);
		        	$("#supplier_npwp").val(dt.data['npwp']);
		        }
		      },
		    });
			}
		}
		else
		{
			$("#supplier_nama_alias").prop('readonly', true);
			$("#supplier_nama_perusahaan").prop('readonly', true);
			$("#supplier_npwp").prop('readonly', true);
			$("#supplier_nama_alias").val('');
			$("#supplier_nama_perusahaan").val('');
			$("#supplier_npwp").val('');
		}
	}

  // GET DATA SUB BELANJA
	function getSubBelanja(jenis_belanja_id)
	{
    var html = '<option value="">Pilih Sub Jenis Belanja</option>';
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('/espj/admin/get_data_sub_belanja') ?>",
      dataType: "json",
      data: {jenis_belanja_id: jenis_belanja_id},
      success: function(json){
        $.each(json, function(i, value) {
          html +='<option value="'+value.id+'">'+value.akun+' - '+value.nama+'</option>';
        });
        $('#jenis_belanja_sub_id').html(html);

				$("#ppk_id").val("0");
				$("#ppk_list_id").val("").trigger('change');
				$("#ppk_list_id").prop("disabled", false);
      },
    });
	}

	// GET DATA SUB DETAIL BELANJA
	function getSubDetailBelanja(jenis_belanja_sub_id)
	{
    var html = '<option value="">Pilih Sub Detail Jenis Belanja</option>';
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('/espj/admin/get_data_sub_detail_belanja') ?>",
      dataType: "json",
      data: {jenis_belanja_sub_id: jenis_belanja_sub_id},
      success: function(json){
        $.each(json, function(i, value) {
          html +='<option value="'+value.id+'">'+value.nama+'</option>';
        });
        $('#jenis_belanja_sub_detail_id').html(html);

				$("#ppk_id").val("0");
				$("#ppk_list_id").val("").trigger('change');
				$("#ppk_list_id").prop("disabled", false);
      },
    });
	}

	// GET DATA SUB DETAIL PPK
	function getSubDetailPPK(jenis_belanja_sub_detail_id)
	{
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('/espj/admin/get_data_sub_detail_ppk') ?>",
      dataType: "json",
      data: {jenis_belanja_sub_detail_id: jenis_belanja_sub_detail_id},
      success: function(dt){
				if (dt.status == 'success')
				{
					if (dt.data['ppk_id'] == '' || dt.data['ppk_id'] == '0')
					{
						$("#ppk_id").val("0");
						$("#ppk_list_id").val("").trigger('change');
						$("#ppk_list_id").prop("disabled", false);
					}
					else
					{
						$("#ppk_id").val(dt.data['ppk_id']);
						$("#ppk_list_id").val(dt.data['ppk_id']).trigger('change');
						$("#ppk_list_id").prop("disabled", true);
					}
				}
				else
				{
					$("#ppk_id").val("0");
					$("#ppk_list_id").val("").trigger('change');
					$("#ppk_list_id").prop("disabled", false);
				}
      },
    });
	}

  // GET DATA SURAT TUGAS
  function getSuratTugas()
  {
    var nomor_st = $("#nomor_st").val();
    if (nomor_st.trim() == '')
    {
      alert('Silahkan isi referensi surat tugas terlebih dahulu');
      $("#nomor_st").focus();
    }
    else
    {
      $.ajax({
        url: '<?php echo site_url();?>espj/admin/get_data_surat_tugas/'+btoa(nomor_st),
  			dataType: 'html',
  			beforeSend: function() {
  				$("#loading-st").show();
  			},
  			success: function (result) {
          $('#space-st').html(result);
          $("#loading-st").hide();
					<?php
					if (!$detail)
					{
						?>
						getSuratTugasValue(nomor_st);
						<?php
					}
					?>
  			}
  		});
    }
  }

	function getSuratTugasValue(nomor_st)
  {
		$.ajax({
			type: "GET",
			url: '<?php echo site_url();?>espj/admin/get_data_surat_tugas_value/'+btoa(nomor_st),
			dataType: 'json',
			success: function (dt) {
				if (dt.status == 'success')
				{
					if (dt.judul == null)
					{
						$("textarea#uraian").val('');
					}
					else
					{
						$("textarea#uraian").val('Biaya paket meeting dalam rangka '+dt.judul);
					}
				}
			}
		});
  }

	function toRp(angka){
		var rev     = parseInt(angka, 10).toString().split('').reverse().join('');
		var rev2    = '';
		for(var i = 0; i < rev.length; i++){
			rev2  += rev[i];
			if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
				rev2 += '.';
			}
		}
		return rev2.split('').reverse().join('');
	}
</script>
