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
		border-radius: 0px 0px 0px 10px;
		margin-right: -13px;
		display: inherit;
		font-size: 12px;
		background: aliceblue;
	}
	.ribbon-bottom {
		width: fit-content;
		padding: 2px 10px;
		background: #fff3e4;
		margin-left: -7px;
		border: 1px dashed red;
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
		display:none;
	}
</style>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_board" '); ?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="card shadow-none box-border">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-info mr-1 fcred"></i> Harap isi data di bawah ini dengan benar.</h3>
					</div>
					<div class="card-body fs14 content-list">
						<div class="form-group row mb-3">
							<label class="col-sm-3">Tahun Anggaran</label>
							<div class="col-sm-2">
								<?= form_dropdown('tahun_anggaran', $list_tahun_anggaran, set_value('tahun_anggaran', isset($default['tahun_anggaran']) ? $default['tahun_anggaran'] : $tahun_anggaran), '', "id='tahun_anggaran' class='form-control form-control-sm' style='width: 100%;' required") ?>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-3">Surat Keputusan</label>
							<div class="col-sm-9">
								<?= form_dropdown('sk_master_id', $list_sk, set_value('sk_master_id', isset($default['sk_master_id']) ? $default['sk_master_id'] : $header->sk_master_id), '', "id='sk_master_id' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-3">Nomor / Tanggal / Periode SK</label>
							<div class="col-sm-3">
								<input type="text" class="form-control form-control-sm" name="nomor_sk" id="nomor_sk" value="<?=$header->nomor_sk?>" placeholder="Nomor Surat Keputusan" readonly required />
							</div>
                            <div class="col-sm-3">
								<input type="text" class="form-control form-control-sm" name="tanggal_sk" id="tanggal_sk" value="<?=$header->tanggal_sk?>" placeholder="Tanggal Surat Keputusan" readonly required />
							</div>
                            <div class="col-sm-3">
								<input type="text" class="form-control form-control-sm" name="periode_sk" id="periode_sk" value="<?php if ($header) { ?><?=date('M', strtotime($header->periode_awal))?> - <?=date('M', strtotime($header->periode_akhir))?> <?=$header->periode_tahun?><?php } ?>" placeholder="Periode Surat Keputusan" readonly />
							</div>
						</div>
                        <div class="form-group row mb-3">
							<label class="col-sm-3">Jenis Belanja</label>
							<div class="col-sm-3">
								<?= form_dropdown('jenis_belanja_id', $list_jenis_belanja, set_value('jenis_belanja_id', isset($default['jenis_belanja_id']) ? $default['jenis_belanja_id'] : $jenis_belanja_id), '', "id='jenis_belanja_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
							</div>
							<div class="col-sm-3">
								<?= form_dropdown('jenis_belanja_sub_id', $list_jenis_belanja_sub, set_value('jenis_belanja_sub_id', isset($default['jenis_belanja_sub_id']) ? $default['jenis_belanja_sub_id'] : $jenis_belanja_sub_id), '', "id='jenis_belanja_sub_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
							</div>
							<div class="col-sm-3">
								<?= form_dropdown('jenis_belanja_sub_detail_id', $list_jenis_belanja_sub_detail, set_value('jenis_belanja_sub_detail_id', isset($default['jenis_belanja_sub_detail_id']) ? $default['jenis_belanja_sub_detail_id'] : $jenis_belanja_sub_detail_id), '', "id='jenis_belanja_sub_detail_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
							</div>
						</div>
						<div class="form-group row mb-3">
							<label class="col-sm-3">PPK</label>
							<div class="col-sm-3">
								<?php
								if ($header->ppk_id != '') {
									$disabled_ppk = 'disabled';
								} else {
									$disabled_ppk = '';
								}
								?>
								<?= str_replace(array("\r", "\n"), '', form_dropdown('ppk_list_id', $list_ppk, $header->ppk_id, '', "id='ppk_list_id' class='form-control form-control-sm select2' style='width:100%;' required $disabled_ppk")) ?>
								<input type="hidden" name="ppk_id" id="ppk_id" value="<?=$header->ppk_id?>"/>
							</div>
						</div>
						<div class="form-group row mb-3">
							<label class="col-sm-3">Uraian Surat Keputusan</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control form-control-sm" name="uraian" placeholder="Uraian Surat Keputusan" rows="5" <?php if ($header) { echo "readonly"; }?>><?php if ($header) { echo $header->uraian; } ?></textarea>
							</div>
						</div>
                        <div class="form-group row mb-2">
							<label class="col-sm-3 col-form-label">Periode Pembayaran</label>
							<div class="col-sm-2">
                                <?= form_dropdown('periode_awal', $list_bulan, set_value('periode_awal', isset($default['periode_awal']) ? $default['periode_awal'] : $periode_awal), '', "id='periode_awal' class='form-control form-control-sm' style='width: 100%;' required") ?>
                            </div>
                            <div class="col-sm-1 text-center pt-1">
                                s.d.
                            </div>
                            <div class="col-sm-2">
                                <?= form_dropdown('periode_akhir', $list_bulan, set_value('periode_akhir', isset($default['periode_akhir']) ? $default['periode_akhir'] : $periode_akhir), '', "id='periode_akhir' class='form-control form-control-sm' style='width: 100%;' required") ?>
                            </div>
                            <div class="col-sm-2">&nbsp;</div>
                            <div class="col-sm-2 d-flex justify-content-end">
                                <input type="text" class="form-control form-control-sm w-25 mr-2" name="jangka_waktu" id="jangka_waktu" value="<?php if ($detail) { echo $detail->jangka_waktu; } else { echo 1; } ?>" placeholder="Jangka Waktu" readonly/><b class="mt-1">Bulan</b>
                            </div>
						</div>
						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<div class="card shadow-none card-widget mb-0" style="box-shadow: none;">
									<div class="card-header px-0 pr-0 pt-1 pb-1 border-0">
										<div class="row">
											<div class="col-sm-3"><h3 class="card-title fs14 fw800">Pelaksana Tugas</h3></div>
											<?php
											if ($metode == 'SINGLE-UPDATE')
											{
												?>
												<div class="col-sm-1" style="flex: 0;">
													<img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm">
												</div>
												<div class="col-sm-4">
													<input type="hidden" name="pelaksana_tugas" value="<?=$spj_pelaksana->internal_auditor_id?>"/>
													<?= form_dropdown('pelaksana_tugas_disable', $list_pelaksana, set_value('pelaksana_tugas_disable', isset($default['pelaksana_tugas_disable']) ? $default['pelaksana_tugas_disable'] : $spj_pelaksana->internal_auditor_id), '', "id='internal_auditor' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' disabled") ?>
												</div>
												<?php
											}
											else if ($metode == 'SINGLE-ADD')
											{
												?>
												<div class="col-sm-5"><button type="button" class="btn btn-sm btn-tool width-available mt-0" data-card-widget="collapse" style="border: 1px dashed #ccc;">Klik disini untuk melihat pelaksana (<?=COUNT($detail_pelaksana)?> Orang Terverifikasi)</button></div>
												<div class="col-sm-4">
													<?= form_dropdown('pelaksana_tugas', $list_pelaksana, set_value('pelaksana_tugas', isset($default['pelaksana_tugas']) ? $default['pelaksana_tugas'] : $pegawai_id), '', "id='internal_auditor' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
												</div>
												<?php
											}
											else if ($metode == 'MULTIPLE-UPDATE')
											{
												?>
												<div class="col-sm-4">
													<input type="hidden" name="pelaksana_tugas" value="ALL"/>
													<?= form_dropdown('pelaksana_tugas_disable', $list_pelaksana, set_value('pelaksana_tugas_disable', isset($default['pelaksana_tugas_disable']) ? $default['pelaksana_tugas_disable'] : 'ALL'), '', "id='internal_auditor' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' disabled") ?>
												</div>
												<?php
											}
											else
											{
												?>
												
												<?php
											}
											?>
                                            <div class="col-sm-5"><button type="button" class="btn btn-sm btn-tool width-available mt-0" data-card-widget="collapse" style="border: 1px dashed #ccc;">Klik disini untuk melihat pelaksana (<b id="jumlah-pelaksana"><?=COUNT($detail)?></b> Orang)</button></div>
                                            <div class="col-sm-4">
                                                <?= form_dropdown('pegawai_id', $list_pelaksana, set_value('pegawai_id', isset($default['pegawai_id']) ? $default['pegawai_id'] : $detail->sk_master_detail_id), '', "id='pegawai_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
                                            </div>
										</div>
									</div>
                                    <div class="card-body px-0 py-0">
                                        <div class="row">
                                            <div class="col-sm-3">&nbsp;</div>
                                            <div class="col-sm-9">
                                                <div class="table-responsive" id="form-peserta">
                                                    <table class="table table-sm table-bordered table-hover mt-2 mb-0" width="100%">
                                                        <tbody>
                                                            <?php
                                                            $no = 1;
                                                            if ($detail_pelaksana) {
                                                                foreach ($detail_pelaksana as $row) {
                                                                    ?>
                                                                    <tr>
                                                                        <td class="countrow" align="center" width="1%"><?=$no++?>.</td>
                                                                        <td align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
                                                                        <td><input name="internal_auditor_id[]" class="form-control binput1" type="hidden" value="<?=$row->id?>"/><?=$row->eksternal_nama?></td>
                                                                        <td><?=$row->eksternal_jabatan?></td>
                                                                        <td><?php if (trim($row->eksternal_panggol) != '') { echo $row->eksternal_panggol; } else { echo "-"; }?></td>
                                                                        <td width="1%"><a class="btn btn-sm action-delete" href="#"><i class="fas fa-trash-alt fcred" title="Hapus Pelaksana"></i></a></td>
                                                                    </tr>
                                                                    <?php
                                                                }
                                                            } else {
                                                                ?>
                                                                <tr>
                                                                    <td colspan="6" align="center"><i class="fcgrey">Silahkan pilih surat keputusan</i></td>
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
			</div>
			<div class="col-sm-3">
				<div class="row">
					<div class="col-12">
						<span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
						<div class="card shadow-none p-2 mt-1" style="border: 1px dashed green;background: aliceblue;">
							<span class="fcgreen fs20" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b id="grandtotal" class="float-right"><?=rupiah($subtotal_transportasi + $subtotal_harian + $subtotal_penginapan + $subtotal_representasi)?></b></span>
						</div>
					</div>
                    <input type="hidden" name="id" value="<?=$header->id?>" />
					<?php
					if ($detail)
					{
						?>
                        <div class="col-6">
                            <button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-secondary alert-warning fw800 mb-3" type="submit" value="ubah" name="ubah" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Ubah</button>
                        </div>
                        <div class="col-6">
                            <a href="<?=site_url()?>espj/transaksi/pengajuan_sk_review/<?=base64_encode($spj_sk_id)?>" class="btn btn-sm btn-danger mb-2 fw800" style="width: 100%;">Batal</a>
                        </div>
                        <?php
					}
					else
					{
						?>
						<div class="col-12">
							<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-secondary alert-warning fw800 mb-3" type="submit" value="simpan" name="simpan" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Simpan & Lanjut Review</button>
						</div>
						<?php
					}
					?>
					<?php
					if ($detail)
					{
						?>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-dot-circle-o fcgreen mr-1"></i> Nomor Surat Tugas</span>
							<div class="card shadow-none box-border p-2 mt-1">
								<span class="fcgrey fs14"><a class="open-st fw800" style="cursor: pointer;color: green;"><?=$detail->nomor_st?></a></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-building-o fcgreen mr-1"></i> Satuan Kerja</span>
							<div class="card shadow-none box-border p-2 mt-1">
								<span class="fcgrey fs14"><?=$detail->pelaksana?></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fas fa-tags fcgreen mr-1 fs12"></i> Tipe Penugasan</span>
							<div class="card shadow-none box-border p-2 mt-1">
								<span class="fcgrey fs14"><?=$detail->tipe_pengawasan?> - <?=$detail->sub_tipe_pengawasan?></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1"></i> Rincian Kegiatan</span>
							<div class="card shadow-none width-available box-border mt-1">
								<div class="card-header pd0">
									<div class="row m-0">
										<div class="col-12">
											<button class="btn btn-link width-available pd0 fs14 content-list" type="button" style="text-align: left;">
												<div class="row mt-2">
													<div class="col-sm-12">
														<span class="fcgrey fw800">Tugas :</span>
														<span class="fcgrey"><?=$detail->tugas?></span>
													</div>
												</div>
											</button>
											<div class="row">
												<div class="col-sm-12 fs12">
													<div class="ribbon-bottom">
														<?php
														if ($lokasi)
														{
															echo '<span>';
															echo '<i class="ion-android-pin fcred"></i>';
															foreach ($lokasi as $row_lokasi)
															{
																if ($detail->jenis_perjadin == 1)
																{
																	?>
																	<b class="fcdarkblue"><?=$row_lokasi->negara_nama?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
																	<?php
																}
																else
																{
																	?>
																	<b class="fcdarkblue"><?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
																	<?php
																}
																?>
																<?php
															}
															echo '</span>';
														}
														else
														{
															if ($row->provinsi != '')
															{
																echo '<span>';
																echo '<i class="ion-android-pin fcred"></i>';
																echo '<b class="fcdarkblue">'.$row->provinsi.', '.$row->lokasi.'</b>';
																echo '</span>';
															}
														}
														?>
													</div>
												</div>
											</div>
										</div>
									</div>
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
<?php echo form_close() ?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('input[type="text"]').setMask();

        $('#periode_awal').bind('change', function() {
			hitungBulan();
		});

		$('#periode_akhir').bind('change', function() {
			hitungBulan();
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
			if (id != '') {
				$("#ppk_id").val(id);
			} else {
				$("#ppk_id").val(0);
			}
		});

        $('#tahun_anggaran').on('change', function() {
			var tahun = $(this).val();
			var html = '<option value="">Pilih Surat Keputusan</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/espj/transaksi/get_master_sk') ?>",
				dataType: "json",
				data: {
					tahun: tahun
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nomor + ' - ' + value.uraian + '</option>';
					});
					$('#sk_master_id').html(html);
				},
			});
		});

        $('#sk_master_id').on('change', function() {
			var sk_master_id = $(this).val();
			var html_option  = '<option value="ALL">Pilih Semua</option>';
			var html_content = '';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/espj/transaksi/get_master_sk_detail') ?>",
				dataType: "json",
				data: {
					sk_master_id: sk_master_id
				},
				success: function(json) {
                    if (json.data) {
                        var periode_sk = getNamaBulan(new Date(json.data['periode_awal']))+' s.d. '+getNamaBulan(new Date(json.data['periode_akhir']))+' '+json.data['periode_tahun']+' ('+json.data['periode_bulan']+' bulan)';
                        $('#nomor_sk').val(json.data['nomor']);
					    $('#tanggal_sk').val(getNamaTanggal(new Date(json.data['tanggal'])));
					    $('#periode_sk').val(periode_sk);
                    } else {
                        $('#nomor_sk').val('');
					    $('#tanggal_sk').val('');
					    $('#periode_sk').val('');
                    }

                    $.each(json.detail, function(i, value) {
						html_option += '<option value="' + value.id + '">' + value.pegawai_nama + ' - ' + value.sk_jabatan_nama + '</option>';
						
                        html_content += '<tr>';
						html_content += '<td align="center" width="1%"><img src="<?=base_url()?>assets/simwas-assets/dist/img/user_blank.png" class="img-circle-sm"></td>';
                        html_content += '<td>'+value.pegawai_nip+'</td>';
                        html_content += '<td><input name="sk_master_detail_id[]" type="hidden" value="'+value.id+'"/>'+value.pegawai_nama+'</td>';
                        html_content += '<td>'+value.sk_jabatan_nama+'</td>';
                        html_content += '<td>'+value.pegawai_instansi+'</td>';
                        html_content += '<td width="1%"><a class="btn btn-sm action-delete" href="#"><i class="fas fa-trash-alt fcred" title="Hapus Pelaksana"></i></a></td>';
                        html_content += '</tr>';
					});
					
                    if(json.detail.length > 0) {
                        $("#form-peserta").delegate("a.action-delete", "click", function(e) {
                            e.preventDefault();
                            var trdel = $(this).closest("tr");
                            if ($('#form-peserta table tr').length > 1) {
                                trdel.closest("tr").remove();
                            }
                        });

                        $('#jumlah-pelaksana').html(json.detail.length);
					    $('#form-peserta table tbody').html(html_content);
                    } else {
                        $('#jumlah-pelaksana').html('0');
                        $('#form-peserta table tbody').html('<tr><td colspan="6" align="center"><i class="fcgrey">Silahkan pilih surat keputusan</i></td></tr>');
                    }

                    $('#sk_master_detail_id').html(html_option);
				},
			});
		});
	});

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

    function getNamaBulan(date) {
        const namaBulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        const bulanIndex = date.getMonth();
        return namaBulan[bulanIndex];
    }

    function getNamaTanggal(date) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return date.toLocaleDateString('id-ID', options);
    }

    function hitungBulan(params) {
        var bulanAwal  = $('#periode_awal').val();
        var bulanAkhir = $('#periode_akhir').val();

        var jumlahBulan;
        if (bulanAwal == '' || bulanAkhir == '') {
            jumlahBulan = 1;
        } else {
            if (bulanAwal <= bulanAkhir) {
                jumlahBulan = bulanAkhir - bulanAwal + 1;
            } else {
                jumlahBulan = (12 - bulanAwal + 1) + bulanAkhir;
            }
        }
        $('#jangka_waktu').val(jumlahBulan);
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
