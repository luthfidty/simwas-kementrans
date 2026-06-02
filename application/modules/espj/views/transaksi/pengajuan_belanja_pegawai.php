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

	.tr-border-hover {
		cursor: pointer;
		color: #000;
	}
	.tr-border-hover:hover {
		background: aliceblue;
		color: #323d90 !important;
		font-weight: 800;
	}
	.tborder {
		border-top: none !important;
	}
	.tvalign {
		vertical-align: middle !important;
	}
	.pic-1 {
		width: 60px;
		height: 40px;
		object-fit: cover;
	}
	.img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 10px;
	}
	.no_availaible {
		background: antiquewhite;
		text-align: center;
	}
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
				<div class="card shadow-none box-border">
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
							<label class="col-sm-2">Jenis Belanja LS</label>
							<div class="col-sm-3">
								<?= form_dropdown('jenis_belanja_id', $list_jenis_belanja, set_value('jenis_belanja_id', isset($default['jenis_belanja_id']) ? $default['jenis_belanja_id'] : $detail->jenis_belanja_id), '', "id='jenis_belanja_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
							</div>
						</div>
						<div class="form-group row mb-3">
							<label class="col-sm-2">Nomor SPP</label>
							<div class="col-sm-3">
								<input type="text" name="nomor" id="nomor" class="form-control form-control-sm" value="<?=$detail->nomor?>" placeholder="Masukan Nomor SPP"/>
							</div>
                            <div class="col-sm-3">
								<div class="input-group date" id="tanggal_spp" data-target-input="nearest">
									<input type="text" name="tanggal" value="<?=$detail->tanggal?>" class="form-control form-control-sm datetimepicker-input tanggal_spp" data-target="#tanggal_spp" placeholder="Pilih tanggal SPP"/>
									<div class="input-group-append" data-target="#tanggal_spp" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row mb-3">
							<label class="col-sm-2">Jenis SPP</label>
							<div class="col-sm-3">
								<?= form_dropdown('jenis_spp_id', $list_jenis_spp, set_value('jenis_spp_id', isset($default['jenis_spp_id']) ? $default['jenis_spp_id'] : $detail->jenis_spp_id), '', "id='jenis_spp_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;'") ?>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-2">&nbsp;</label>
							<div class="col-sm-4">
								<?= form_dropdown('jenis_spp_sub_id', $list_jenis_spp_sub, set_value('jenis_spp_sub_id', isset($default['jenis_spp_sub_id']) ? $default['jenis_spp_sub_id'] : $detail->jenis_spp_sub_id), '', "id='jenis_spp_sub_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;'") ?>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-2">&nbsp;</label>
							<div class="col-sm-5">
								<?= form_dropdown('jenis_spp_sub_detail_id', $list_jenis_spp_sub_detail, set_value('jenis_spp_sub_detail_id', isset($default['jenis_spp_sub_detail_id']) ? $default['jenis_spp_sub_detail_id'] : $detail->jenis_spp_sub_detail_id), '', "id='jenis_spp_sub_detail_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;'") ?>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-2">Uraian SPP</label>
							<div class="col-sm-10">
								<textarea type="text" class="form-control form-control-sm" id="uraian" name="uraian" placeholder="Uraian SPP" rows="5"><?=$detail->uraian?></textarea>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-2">Nilai SPP</label>
							<div class="col-sm-8">
                                <div id="form-akun-pengeluaran">
                                    <?php
                                    if ($akun_pengeluaran) {
                                        $lastItemPengeluaran = end($akun_pengeluaran);
                                        foreach ($akun_pengeluaran as $row_pengeluaran) {
                                            ?>
                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <input type="hidden" name="id_detail[]" value="<?=$row_pengeluaran->id?>">
                                                    <input type="hidden" name="kategori_detail[]" value="PENGELUARAN">
                                                    <?=str_replace(array("\r", "\n"),'',form_dropdown('akun[]',$list_akun_pengeluaran,$row_pengeluaran->akun,'', "class='form-control form-control-sm binput1' style='width:100%;' required"))?><?php if ($row_pengeluaran != $lastItemPengeluaran) { echo '<br>'; } ?>
                                                </div>
                                                <div class="col-sm-4">
								                    <input type="text" alt="integer" id="nominal-pengeluaran-<?=$row_pengeluaran->id?>" name="nominal[]" value="<?=$row_pengeluaran->nominal * 1?>" class="form-control form-control-sm nominal-pengeluaran" placeholder="Rp. xxx.xxx.xxx" required>
                                                </div>
                                                <div class="col-sm-1 pt-1">
                                                    <span class="cpointer delete-akun-pengeluaran" title="Hapus Akun Pengeluaran"><i class="fa fa-times text-danger"></i></span>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <div class="row">
                                            <div class="col-sm-7">
                                                <input type="hidden" name="id_detail[]" value="">
								                <input type="hidden" name="kategori_detail[]" value="PENGELUARAN">
                                                <?=str_replace(array("\r", "\n"),'',form_dropdown('akun[]',$list_akun_pengeluaran,'','', "class='form-control form-control-sm binput1' style='width:100%;' required"))?>
                                            </div>
                                            <div class="col-sm-4">
								                <input type="text" alt="integer" id="nominal-pengeluaran-0" name="nominal[]" value="0" class="form-control form-control-sm nominal-pengeluaran" placeholder="Rp. xxx.xxx.xxx" required>
                                            </div>
                                            <div class="col-sm-1 pt-1">
                                                <span class="cpointer delete-akun-pengeluaran" title="Hapus Akun Pengeluaran"><i class="fa fa-times text-danger"></i></span>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-2">&nbsp;</label>
							<div class="col-sm-8">
                                <div class="row">
                                    <div class="col-sm-7 text-right">Total Nilai</div>
							        <div class="col-sm-4">
								        <input type="text" alt="integer" id="nilai" name="nilai" value="<?=$detail->nilai * 1?>" class="form-control form-control-sm" placeholder="Rp. xxx.xxx.xxx" readonly required>
							        </div>
							    </div>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-2">&nbsp;</label>
							<div class="col-sm-3">
								<?= form_dropdown('realisasi_satker_id', $list_satker, set_value('realisasi_satker_id', isset($default['realisasi_satker_id']) ? $default['realisasi_satker_id'] : $detail->realisasi_satker_id), '', "id='realisasi_satker_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
							</div>
							<div class="col-sm-7 pt-1 text-gray">
                                <i class="fa fa-warning"></i> Pembebanan Realisasi Biaya
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-2">&nbsp;</label>
							<div class="col-sm-3">
                                <button type="button" class="btn btn-sm btn-primary btn-block add-akun-pengeluaran"><i class="fa fa-plus mr-2"></i>Tambah Akun Pengeluaran</button>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-2">Potongan SPP</label>
							<div class="col-sm-8">
                                <div id="form-akun-potongan">
                                    <?php
                                    if ($akun_potongan) {
                                        $lastItemPotongan = end($akun_potongan);
                                        foreach ($akun_potongan as $row_potongan) {
                                            ?>
                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <input type="hidden" name="id_detail[]" value="<?=$row_potongan->id?>">
                                                    <input type="hidden" name="kategori_detail[]" value="POTONGAN">
                                                    <?=str_replace(array("\r", "\n"),'',form_dropdown('akun[]',$list_akun_potongan,$row_potongan->akun,'', "class='form-control form-control-sm binput2' style='width:100%;' required"))?><?php if ($row_potongan != $lastItemPotongan) { echo '<br>'; } ?>
                                                </div>
                                                <div class="col-sm-4">
								                    <input type="text" alt="integer" id="nominal-potongan-<?=$row_potongan->id?>" name="nominal[]" value="<?=$row_potongan->nominal * 1?>" class="form-control form-control-sm nominal-potongan" placeholder="Rp. xxx.xxx.xxx" required>
                                                </div>
                                                <div class="col-sm-1 pt-1">
                                                    <span class="cpointer delete-akun-potongan" title="Hapus Akun Potongan"><i class="fa fa-times text-danger"></i></span>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <div class="row">
                                            <div class="col-sm-7">
								                <input type="hidden" name="id_detail[]" value="">
								                <input type="hidden" name="kategori_detail[]" value="POTONGAN">
                                                <?=str_replace(array("\r", "\n"),'',form_dropdown('akun[]',$list_akun_potongan,'','', "class='form-control form-control-sm binput2' style='width:100%;' required"))?>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" alt="integer" id="nominal-potongan-0" name="nominal[]" value="0" class="form-control form-control-sm nominal-potongan" placeholder="Rp. xxx.xxx.xxx" required>
                                            </div>
                                            <div class="col-sm-1 pt-1">
                                                <span class="cpointer delete-akun-potongan" title="Hapus Akun Potongan"><i class="fa fa-times text-danger"></i></span>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-2">&nbsp;</label>
							<div class="col-sm-8">
                                <div class="row">
                                    <div class="col-sm-7 text-right">Total Potongan</div>
							        <div class="col-sm-4">
								        <input type="text" alt="integer" id="potongan" name="potongan" value="<?=$detail->potongan * 1?>" class="form-control form-control-sm" placeholder="Rp. xxx.xxx.xxx" readonly required>
							        </div>
							    </div>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-2">&nbsp;</label>
							<div class="col-sm-3">
                                <button type="button" class="btn btn-sm btn-primary btn-block add-akun-potongan"><i class="fa fa-plus mr-2"></i>Tambah Akun Potongan</button>
							</div>
						</div>
						<div class="form-group row mb-3">
							<label class="col-sm-2">PPK</label>
							<div class="col-sm-3">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('ppk_id', $list_ppk, $detail->ppk_id, '', "id='ppk_id' class='form-control form-control-sm select2' style='width:100%;' required $disabled_ppk")) ?>
							</div>
						</div>
						<div class="form-group row mb-3">
							<label class="col-sm-2">Total Pembayaran</label>
							<div class="col-sm-3">
								<input type="text" alt="integer" id="total" name="total" value="<?=$detail->total * 1?>" class="form-control form-control-sm" placeholder="Rp. xxx.xxx.xxx" required readonly>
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
									<?= form_dropdown('jenis_lampiran', $list_jenis_lampiran, set_value('jenis_lampiran', isset($default['jenis_lampiran']) ? $default['jenis_lampiran'] : '0'), '', "id='jenis_lampiran' class='form-control form-control-sm' style='width: 100%;margin-top: -5px;'") ?>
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
						<div class="card shadow-none box-border p-2 mt-1" style="border: 1px dashed green;background: aliceblue;">
							<span class="fcgreen fs20" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b id="grandtotal" class="float-right"><?=rupiah2($detail->total * 1)?></b></span>
						</div>
					</div>
					<input type="hidden" name="spj_belanja_id" value="<?=$id?>"/>
					<?php
					if ($detail)
					{
						?>
						<div class="col-sm-6">
							<a href="<?=site_url()?>espj/transaksi/pengajuan_belanja_review/<?=base64_encode($detail->id)?>" class="btn btn-sm btn-default fw800 mb-3" style="width: 100%;">Kembali</a>
						</div>
						<div class="col-sm-6">
							<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-secondary alert-warning fw800 mb-3" type="submit" value="simpan" name="simpan" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Simpan</button>
						</div>
						<?php
					}
					else
					{
						?>
						<div class="col-sm-12">
							<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-secondary alert-warning fw800 mb-3" type="submit" value="simpan" name="simpan" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Simpan & Lanjut Review</button>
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
    function HitungPengeluaran() {
        var total = 0;
        var cusid_ele = document.getElementsByClassName('nominal-pengeluaran');
        for (var i = 0; i < cusid_ele.length; ++i) {
            if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
                total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
        }
        document.getElementById('nilai').value=toRp(total);
        HitungTotal();
    }

    function HitungPotongan() {
        var total = 0;
        var cusid_ele = document.getElementsByClassName('nominal-potongan');
        for (var i = 0; i < cusid_ele.length; ++i) {
            if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
                total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
        }
        document.getElementById('potongan').value=toRp(total);
        HitungTotal();
    }

    function HitungTotal() {
        var nilai    = $("#nilai").val().replace(/\./g, "") * 1;
        var potongan = $("#potongan").val().replace(/\./g, "") * 1;
        var total    = nilai - potongan;
		$("#total").val(toRp(total));
		$("#grandtotal").html(toRp(total));
    }

	$(document).ready(function () {
		$('input[type="text"]').setMask();

		$('.binput1').select2();
        
		$('.binput2').select2();

		$('#tanggal_spp').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('body').on('change', '#pegawai_id', function() {
			var pegawai_id = $(this).val();
			getPegawai(pegawai_id);
		});

		$('body').on('change', '#jenis_spp_id', function() {
			var jenis_spp_id = $(this).val();
			getSubSPP(jenis_spp_id);
			getSubDetailSPP(null);
		});

		$('body').on('change', '#jenis_spp_sub_id', function() {
			var jenis_spp_sub_id = $(this).val();
			getSubDetailSPP(jenis_spp_sub_id);
		});

        $('body').on('keyup', '.nominal-pengeluaran', function() {
			HitungPengeluaran();
		});

        $('body').on('keyup', '.nominal-potongan', function() {
			HitungPotongan();
		});

        $('body').on('click', '.add-akun-pengeluaran', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-akun-pengeluaran').prepend("<div class='row'><div class='col-sm-7'><input type='hidden' name='id_detail[]' value=''><input type='hidden' name='kategori_detail[]' value='PENGELUARAN'><?=str_replace(array("\r", "\n"),'',form_dropdown('akun[]',$list_akun_pengeluaran,'','', "class='form-control form-control-sm binput1' style='width:100%;' required"))?><br></div><div class='col-sm-4'><input type='text' alt='integer' id='nominal-pengeluaran-0' name='nominal[]' value='0' class='form-control form-control-sm nominal-pengeluaran' placeholder='Rp. xxx.xxx.xxx' required></div><div class='col-sm-1 pt-1'><span class='cpointer delete-akun-pengeluaran' title='Hapus Akun Pengeluaran'><i class='fa fa-times text-danger'></i></span></div></div>");
			$('input[type="text"]').setMask();
            $('#form-akun-pengeluaran').find('.binput1').attr('id','akun_pengeluaran'+bcount);
			$("#akun_pengeluaran"+bcount).select2();
		});

        $('body').on('click', '.delete-akun-pengeluaran', function(e) {
			e.preventDefault();
			var trdel = $(this).closest("div .row");
			if ($('#form-akun-pengeluaran div').length>1){
				if (trdel.find('.binput1').val()) {
                    var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju == true) {
						trdel.closest("div").remove();
                        HitungPengeluaran();
					}
				} else {
					trdel.closest("div").remove();
                    HitungPengeluaran();
				}
			}
		});

        $('body').on('click', '.add-akun-potongan', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-akun-potongan').prepend("<div class='row'><div class='col-sm-7'><input type='hidden' name='id_detail[]' value=''><input type='hidden' name='kategori_detail[]' value='POTONGAN'><?=str_replace(array("\r", "\n"),'',form_dropdown('akun[]',$list_akun_potongan,'','', "class='form-control form-control-sm binput2' style='width:100%;' required"))?><br></div><div class='col-sm-4'><input type='text' alt='integer' id='nominal-potongan-0' name='nominal[]' value='0' class='form-control form-control-sm nominal-potongan' placeholder='Rp. xxx.xxx.xxx' required></div><div class='col-sm-1 pt-1'><span class='cpointer delete-akun-potongan' title='Hapus Akun Potongan'><i class='fa fa-times text-danger'></i></span></div></div>");
			$('input[type="text"]').setMask();
            $('#form-akun-potongan').find('.binput2').attr('id','akun_potongan'+bcount);
			$("#akun_potongan"+bcount).select2();
		});

        $('body').on('click', '.delete-akun-potongan', function(e) {
			e.preventDefault();
			var trdel = $(this).closest("div .row");
			if ($('#form-akun-potongan div').length>1){
				if (trdel.find('.binput2').val()) {
                    var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju == true) {
					    trdel.closest("div").remove();
                        HitungPotongan();
					}
				} else {
					trdel.closest("div").remove();
                    HitungPotongan();
				}
			}
		});
	});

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

    // GET DATA SUB SPP
    function getSubSPP(spp_id)
    {
        var html = '<option value="">Pilih Sub Jenis SPP</option>';
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('/espj/admin/get_data_sub_spp') ?>",
            dataType: "json",
            data: {spp_id: spp_id},
            success: function(json){
                $.each(json, function(i, value) {
                    html +='<option value="'+value.id+'">'+value.kode+' - '+value.nama+'</option>';
                });
                $('#jenis_spp_sub_id').html(html);
            },
        });
    }

	// GET DATA SUB DETAIL SPP
    function getSubDetailSPP(spp_sub_id)
    {
        var html = '<option value="">Pilih Sub Detail Jenis SPP</option>';
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('/espj/admin/get_data_sub_detail_spp') ?>",
            dataType: "json",
            data: {spp_sub_id: spp_sub_id},
            success: function(json){
                $.each(json, function(i, value) {
                    html +='<option value="'+value.id+'">'+value.kode+' - '+value.nama+'</option>';
                });
                $('#jenis_spp_sub_detail_id').html(html);
            },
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
