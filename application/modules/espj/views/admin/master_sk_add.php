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
			<div class="col-sm-12">
				<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
				<div class="card shadow-none box-border">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-info-circle mr-1"></i> Harap isi data di bawah ini dengan benar.</h3>
					</div>
					<div class="card-body fs14 content-list">
                        <div class="row">
                            <div class="col-sm-9">
                                <div class="form-group row mb-3">
                                    <label class="col-sm-2">Tahun</label>
                                    <div class="col-sm-2">
                                        <?= form_dropdown('periode_tahun', $list_tahun, set_value('periode_tahun', isset($default['periode_tahun']) ? $default['periode_tahun'] : $periode_tahun), '', "id='periode_tahun' class='form-control form-control-sm' style='width: 100%;' required") ?>
                                    </div>
                                </div>
                                <div class="form-group row mb-3">
                                    <label class="col-sm-2">Periode Surat Keputusan</label>
                                    <div class="col-sm-2">
                                        <?= form_dropdown('periode_awal', $list_bulan, set_value('periode_awal', isset($default['periode_awal']) ? $default['periode_awal'] : $periode_awal), '', "id='periode_awal' class='form-control form-control-sm' style='width: 100%;' required") ?>
                                    </div>
                                    <div class="col-sm-1 text-center pt-1">
                                        s.d.
                                        <input type="hidden" name="periode_bulan" id="periode_bulan" value="<?php if ($detail) { echo $detail->periode_bulan; } else { echo 12; } ?>"/>
                                    </div>
                                    <div class="col-sm-2">
                                        <?= form_dropdown('periode_akhir', $list_bulan, set_value('periode_akhir', isset($default['periode_akhir']) ? $default['periode_akhir'] : $periode_akhir), '', "id='periode_akhir' class='form-control form-control-sm' style='width: 100%;' required") ?>
                                    </div>
                                </div>
                                <div class="form-group row mb-3">
                                    <label class="col-sm-2">Nomor Surat Keputusan</label>
                                    <div class="col-sm-4">
                                        <input type="text" name="nomor" id="nomor" class="form-control form-control-sm" value="<?=$detail->nomor?>" placeholder="Masukan nomor SK"/>
                                    </div>
                                </div>
								<div class="form-group row mb-3">
                                    <label class="col-sm-2">Jenis Surat Keputusan</label>
                                    <div class="col-sm-6">
                                        <?= form_dropdown('jenis_sk', $list_jenis_sk, set_value('jenis_sk', isset($default['jenis_sk']) ? $default['jenis_sk'] : $detail->jenis_sk), '', "id='jenis_sk' class='form-control form-control-sm' style='width: 100%;' required") ?>
                                    </div>
                                </div>
                                <div class="form-group row mb-3">
                                    <label class="col-sm-2">Tanggal Surat Keputusan</label>
                                    <div class="col-sm-3">
                                        <div class="input-group date" id="tanggal_sk" data-target-input="nearest">
                                            <input type="text" name="tanggal" value="<?=$detail->tanggal?>" class="form-control form-control-sm datetimepicker-input tanggal_sk" data-target="#tanggal_sk" placeholder="Pilih Tanggal SK"/>
                                            <div class="input-group-append" data-target="#tanggal_sk" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-3">
                                    <label class="col-sm-2">Uraian Surat Keputusan</label>
                                    <div class="col-sm-10">
                                        <textarea type="text" class="form-control form-control-sm" id="uraian" name="uraian" placeholder="Uraian SK" rows="5"><?=$detail->uraian?></textarea>
                                    </div>
                                </div>
                                <?php
                                if (!$detail) {
                                    ?>
                                    <div class="form-group row mb-3">
                                        <label class="col-sm-2">Lampiran Surat Keputusan</label>
                                        <div class="col-sm-10">
                                            <div class="file-loading">
                                                <input name="files[]" data-show-upload="false" class="file" type="file" data-min-file-count="0" data-theme="fas" accept="application/pdf">
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="col-sm-3">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
                                        <div class="card shadow-none box-border p-2 mt-1" style="border: 1px dashed green;background: aliceblue;">
                                            <span class="fcgreen fs20" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b id="grandtotal" class="float-right"><?=rupiah2($total_kotor->total)?></b></span>
                                        </div>
                                    </div>
                                    <input type="hidden" name="sk_master_id" value="<?=$detail->id?>"/>
                                    <?php
                                    if ($detail)
                                    {
                                        ?>
                                        <div class="col-sm-6">
                                            <a href="<?=site_url()?>espj/admin/master_sk_detail/<?=base64_encode($detail->id)?>" class="btn btn-sm btn-default fw800 mb-3" style="width: 100%;">Kembali</a>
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
                            <div class="col-sm-12">
                                <div class="form-group mb-0">
                                    <div class="col-sm-12 p-0">
                                        <h6 class="header-bluesky"><b><i class="ion-ios-people ml-2 mr-1"></i> Susunan Satuan Tugas</b> 
                                            <span class="header-bluesky-add action-add-eksternal"><b><i class="fa fa-plus"></i></b> Add Eksternal</span>
                                            <span data-toggle="modal" data-target="#pegawaiModal" class="header-bluesky-add mr-2"><b><i class="fa fa-plus"></i></b> Add Internal</span>
                                        </h6>
                                    </div>
                                    <div class="col-sm-12 p-0">
                                        <div class="table-responsive" id="form-peserta">
                                            <table class="table table-sm table-bordered mb-0" width="100%" id="datatable1">
                                                <thead>
                                                    <tr class="fw800 fs14" style="color: #3c8dbc;">
                                                        <td align="center" class="tvalign" width="1%">NO</td>
                                                        <td align="center" class="tvalign" width="15%">NAMA</td>
                                                        <td align="center" class="tvalign" width="10%">NIP</td>
                                                        <td align="center" class="tvalign" width="10%">NPWP</td>
                                                        <td align="center" class="tvalign" width="15%">SATKER/INSTANSI</td>
                                                        <td align="center" class="tvalign" width="10%">GOL</td>
                                                        <td align="center" class="tvalign" width="10%">TARIF PPH PS 21 (%)</td>
                                                        <td align="center" class="tvalign" width="10%">JABATAN</td>
                                                        <td align="center" class="tvalign" width="10%">HONOR PERBULAN</td>
                                                        <td align="center" class="tvalign" width="1%">AKSI</td>
                                                    </tr>
                                                </thead>
                                                <tbody class="fs14 fw200">
                                                    <?php
                                                    $no = 1;
                                                    if ($susunan_pegawai) {
                                                        foreach ($susunan_pegawai as $row) {
                                                            if ($row->kategori == 'EKSTERNAL') {
                                                                ?>
                                                                <tr class="<?=$class_tanggal?>" style="background: <?=$bg_tanggal?>;">
                                                                    <td class="countrow" align="center" width="1%"><?=$no++?></td>
                                                                    <td><input name="id_auditor_eksternal[]" id="id_auditor_eksternal_<?=$row->id?>" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/><input name="eksternal_nama[]" id="autocomplete-<?=$row->id?>" class="form-control form-control-sm binput3" placeholder="Nama" type="text" value="<?=$row->pegawai_nama?>" required/></td>
                                                                    <td><input name="eksternal_nip[]" id="eksternal-nip-<?=$row->id?>" class="form-control form-control-sm" placeholder="NIP" type="number" value="<?=$row->pegawai_nip?>"/></td>
                                                                    <td><input name="eksternal_npwp[]" class="form-control form-control-sm" placeholder="NPWP" type="text" value="<?=$row->pegawai_npwp?>" required/></td>
                                                                    <td><input name="eksternal_instansi[]" id="eksternal-instansi-<?=$row->id?>" class="form-control form-control-sm" placeholder="Instansi" type="text" value="<?=$row->pegawai_instansi?>"/></td>
                                                                    <td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_golongan[]', $list_golongan, $row->pegawai_golongan, '', "id='eksternal-golongan-".$row->id."' class='form-control form-control-sm' style='width:100%;' required")) ?></td>
                                                                    <td><input name="eksternal_tarif_pph21[]" id="tarifpph-<?=$row->id?>" class="form-control form-control-sm" placeholder="Tarif PPh Ps 21" type="text" value="<?=$row->tarif_pph21 * 1?>" required/></td>
                                                                    <td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_jabatan_id[]', $list_jabatan, $row->sk_jabatan_id, '', "id='eksternal-jabatan-".$row->id."' class='form-control form-control-sm' style='width:100%;' required")) ?></td>
                                                                    <td class="tvalign"><input type="text" alt="integer" name="eksternal_honor[]" id="honor-<?=$row->id?>" value="<?=$row->tarif_honor * 1?>" class="form-control form-control-sm honor" placeholder="Honor Perbulan" required/></td>
                                                                    <td align="center"><a class="btn btn-sm btn-danger action-delete-eksternal" href="#"><i class="fa fa-trash"></i></a></td>
                                                                </tr>
                                                                <script type="text/javascript">
                                                                    $(document).ready(function() {
                                                                        generateAutocomplete(<?=$row->id?>);
                                                                        $("#eksternal-golongan-<?=$row->id?>").change(function() {
                                                                            var golongan = $(this).val();
                                                                            get_data_pph21(golongan, '<?=$row->id?>');
                                                                        });
                                                                        $("#eksternal-jabatan-<?=$row->id?>").change(function() {
                                                                            var jabatan = $(this).val();
                                                                            var tahun   = $('#periode_tahun').val();
                                                                            get_data_tarif_sk(tahun, jabatan, '<?=$row->id?>');
                                                                        });
                                                                    });
                                                                </script>
                                                                <?php
                                                            } else {
                                                                ?>
                                                                <tr id="bg-pelaksana-<?=$row->id?>" class="<?=$class_tanggal?> space-pegawai-<?=$row->auditor_id?>" style="background:<?=$bg_tanggal?>;">
                                                                    <td class="countrow" align="center" width="1%"><?=$no++?></td>
                                                                    <td><input name="id_auditor_internal[]" id="id_auditor_internal_<?=$row->id?>" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('auditor_id[]', $list_peserta, $row->pegawai_id, '', "id='auditor-".$row->id."' class='form-control form-control-sm select2 binput1' style='width:100%;' required")) ?></td>
                                                                    <td><span id="internal-nip-<?=$row->id?>"><?=$row->pegawai_nip?></span></td>
                                                                    <td><input name="internal_npwp[]" id="internal-npwp-<?=$row->id?>" class="form-control form-control-sm" placeholder="NPWP" type="text" value="<?=$row->pegawai_npwp?>" required/></td>
                                                                    <td><span id="internal-instansi-<?=$row->id?>"><?=$row->pegawai_instansi?></span></td>
                                                                    <td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_golongan[]', $list_golongan, $row->pegawai_golongan, '', "id='internal-golongan-".$row->id."' class='form-control form-control-sm binput2' style='width:100%;' required")) ?></td>
                                                                    <td><input name="internal_tarif_pph21[]" id="tarifpph-<?=$row->id?>" class="form-control form-control-sm" placeholder="Tarif PPh Ps 21" type="text" value="<?=$row->tarif_pph21 * 1?>" required/></td>
                                                                    <td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_jabatan_id[]', $list_jabatan, $row->sk_jabatan_id, '', "id='internal-jabatan-".$row->id."' class='form-control form-control-sm' style='width:100%;' required")) ?></td>
                                                                    <td class="tvalign"><input type="text" alt="integer" name="internal_honor[]" id="honor-<?=$row->id?>" value="<?=$row->tarif_honor * 1?>" class="form-control form-control-sm honor" placeholder="Honor Perbulan" required/></td>
                                                                    <td width="1%" align="center"><a class="btn btn-sm btn-danger action-delete" id="delete-<?=$row->auditor_id?>" href="#"><i class="fa fa-trash"></i></a></td>
                                                                </tr>
                                                                <script type="text/javascript">
                                                                    $(document).ready(function() {
                                                                        $("#auditor-<?=$row->id?>").change(function() {
                                                                            var auditor_id = $(this).val();
                                                                            get_data_pegawai(auditor_id, '<?=$row->id?>');
                                                                        });
                                                                        $("#internal-golongan-<?=$row->id?>").change(function() {
                                                                            var golongan = $(this).val();
                                                                            get_data_pph21(golongan, '<?=$row->id?>');
                                                                        });
                                                                        $("#internal-jabatan-<?=$row->id?>").change(function() {
                                                                            var jabatan = $(this).val();
                                                                            var tahun   = $('#periode_tahun').val();
                                                                            get_data_tarif_sk(tahun, jabatan, '<?=$row->id?>');
                                                                        });
                                                                    });
                                                                </script>
                                                                <?php
                                                            }
                                                        }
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
</section>
<?php echo form_close() ?>
<div id="activator"></div>

<div class="modal fade" id="pegawaiModal" tabindex="-1" role="dialog" aria-labelledby="pegawaiModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-xl ffRoboto">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs16 fw200 width-available"><i class="fa fa-angle-double-right"></i> Daftar Pegawai</h5>
			</div>
			<div class="modal-body p-3" style="overflow: auto;">
				<div class="row">
					<div class="col-lg-12">
						<h4 class="fs14 fw800 text-center border p-2 text-white" style="background: #0766cc;">FILTER TIM KERJA</h4>
					</div>
					<div class="col-lg-12 p-2 pt-4 mb-2">
						<div class="row">
							<?php
							foreach ($bidang as $row_bidang) {
								?>
								<div class="col-sm-3 col-md-3 col-lg-3">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
											<input type="checkbox" name="tim_kerja[]" class="tim-kerja" id="<?=$row_bidang->nama?>" value="<?=$row_bidang->nama?>">
											<label class="ellipsis" for="<?=$row_bidang->nama?>" title="<?=$row_bidang->nama?>">
												<h5 class="mb-0 fs16"><?=$row_bidang->nama?></h5>
											</label>
										</div>
									</div>
								</div>
								<?php
							}
							?>
						</div>
					</div>
					<div class="col-lg-12">
						<table class="table table-sm table-bordered table-hover fs14" id="datatable-pegawai" width="100%">
							<thead class="text-white fw800" style="background: #0766cc;">
								<tr>
									<td align="center">NO</td>
									<td align="center">NAMA</td>
									<td align="center">SATUAN KERJA</td>
									<td align="center">TIM KERJA</td>
									<td align="center">JABATAN</td>
									<td align="center">ADD <i class="fa fa-check-circle"></i></td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no_pelaksana  = 1;
								$tim_kerja     = '';
								if ($daftar_pegawai) 
								{
									foreach ($daftar_pegawai as $row) 
									{
										if ($row->pegawai_id != '') {
											$checked = 'checked';
										} else {
											$checked = '';
										}

										if ($tim_kerja != $row->tim_kerja) {
											?>
											<tr class="pegawai-search" data-category="<?=$row->tim_kerja?>">
												<td align="center" colspan="6" class="fw800" style="background: aliceblue;"><?=strtoupper(strtolower($row->tim_kerja))?></i></td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
											</tr>
											<?php
										}
										?>
										<tr class="pegawai-search" data-category="<?=$row->tim_kerja?>">
											<td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
											<td>
												<img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> 
												<?=$row->nama?>
											</td>
											<td><?=$row->satuan_kerja?></td>
											<td><?=$row->tim_kerja?></td>
											<td><?=$row->jabatan?></td>
											<td align="center" class="tvalign" width="5%">
												<div class="icheck-primary d-inline">
													<input type="checkbox" name="cbAdd[]" id="cb-<?=$row->id?>" value="1" class="form-control cb-add" style="width: 16px;height: 16px;cursor: pointer;" <?=$checked?>>
													<label class="ellipsis" for="cb-<?=$row->id?>">
														&nbsp;
													</label>
												</div>
											</td>
										</tr>
										<?php
										$tim_kerja = $row->tim_kerja;
									}
								}
								else
								{
									?>
									<tr>
										<td align="center" colspan="6"><i class="fcgrey">Pegawai tidak tersedia</i></td>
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
<script type="text/javascript">
    function HitungTotal() {
        var total = 0;
        var cusid_ele = document.getElementsByClassName('honor');
        for (var i = 0; i < cusid_ele.length; ++i) {
            if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
                total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
        }

        var jumlahBulan = $('#periode_bulan').val();
        var totalHonor  = jumlahBulan * total;
        $('#grandtotal').html(toRp(totalHonor));
    }

    function get_data_pegawai(auditor_id, id) 
	{
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/audit/manajemen/get_data_pegawai') ?>",
			dataType: "json",
			data: {
				auditor_id: auditor_id,
			},
			success: function(data) {
				if (data.status == 'success') {
					$("#internal-nip-"+id).html(data.result['nip']);
                    $("#internal-golongan-"+id).val(data.golongan).change();
					$("#internal-instansi-"+id).html(data.result['satker']);
					$("#internal-npwp-"+id).val(data.result['npwp_no']);
				} else {
                    $("#internal-nip-"+id).html('-');
                    $("#internal-golongan-"+id).val('').change();
					$("#internal-instansi-"+id).html('-');
					$("#internal-npwp-"+id).val('');
                }
			}
		});
	}

    function get_data_pph21(golongan, id) 
	{
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/espj/admin/get_data_pph21') ?>",
			dataType: "json",
			data: {
				golongan: golongan,
			},
			success: function(data) {
				if (data.status == 'success') {
					$("#tarifpph-"+id).val(data.result['pph21']);
				} else {
					$("#tarifpph-"+id).val(0);
                }
			}
		});
	}

    function get_data_tarif_sk(tahun, jabatan, id) 
	{
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/espj/admin/get_data_tarif_sk') ?>",
			dataType: "json",
			data: {
				tahun: tahun,
				jabatan: jabatan,
			},
			success: function(data) {
				if (data.status == 'success') {
					$("#honor-"+id).val(toRp(data.result['tarif']));
				} else {
					$("#honor-"+id).val(0);
                }
                HitungTotal();
			}
		});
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
        $('#periode_bulan').val(jumlahBulan);

        HitungTotal();
    }

	function nomorCounter() {
		$('#form-peserta table tr td.countrow').each(function(index) {
			var rowIndex = $(this).parent().index('#form-peserta table tr');
			<?php
			if (!$susunan_pegawai) 
			{
				?>
				$(this).html(rowIndex);
				<?php
			}
			else
			{
				?>
				$(this).html(rowIndex);
				<?php
			}
			?>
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

    function generateAutocomplete(id) {
		$("#autocomplete-"+id).autocomplete({
			source: function(request, response) {
				$.ajax({
					url: "<?php echo site_url('/audit/manajemen/get_data_pegawai_eksternal') ?>",
					dataType: "json",
					data: {
						term: request.term
					},
					success: function(data) {
						response(data);
					}
				});
			},
			minLength: 2,
			select: function(event, ui) {
				var nip = ui.item.nip;
				var jabatan = ui.item.jabatan;
				var pangkat_golongan = ui.item.pangkat_golongan;
				var instansi = ui.item.instansi;
				$("#eksternal-nip-"+id).val(nip);
				$("#eksternal-jabatan-"+id).val(jabatan);
				$("#eksternal-panggol-"+id).val(pangkat_golongan);
				$("#eksternal-instansi-"+id).val(instansi);
			}
		});
	}

	$(document).ready(function () {
		$('input[type="text"]').setMask();

		$('#tanggal_sk').datetimepicker({
			format: 'Y-MM-DD'
		});

        $("#datatable-pegawai").dataTable({
			"responsive": false,
			"paging":   false,
			"autoWidth": false,
			"info":     false,
			"searching": true,
			"ordering": false,
			"fixedHeader": false
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();

		$('#periode_awal').bind('change', function() {
			hitungBulan();
		});

		$('#periode_akhir').bind('change', function() {
			hitungBulan();
		});

        $('body').on('keyup', '.honor', function() {
			HitungTotal();
		});

		$('.cb-add').bind('click', function(e) {
			var auditor_id = $(this).attr('id').split('-')[1];
			var isChecked = $(this).is(":checked");
			if (isChecked) {
				var bcount = Math.floor(Math.random() * 500) + 1;
				$('#form-peserta table').append("<tr id='bg-pelaksana-"+bcount+"' class='space-pegawai-"+auditor_id+"'><td class='countrow' align='center' width='1%'></td><td><input name='id_auditor_internal[]' id='id_auditor_internal_"+bcount+"' class='form-control form-control-sm' type='hidden' value=''/><?= str_replace(array("\r", "\n"), '', form_dropdown('auditor_id[]', $list_peserta, '', '', "class='form-control form-control-sm binput1' style='width:100%;' required")) ?></td><td><span id='internal-nip-"+bcount+"'>NIP</span></td><td><input name='internal_npwp[]' id='internal-npwp-"+bcount+"' class='form-control form-control-sm' placeholder='NPWP' type='text' value='' required/></td><td><span id='internal-instansi-"+bcount+"'>Satker/Instansi</span></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_golongan[]', $list_golongan, '', '', "class='form-control form-control-sm binput2' style='width:100%;' required")) ?></td><td><input name='internal_tarif_pph21[]' id='tarifpph-"+bcount+"' class='form-control form-control-sm' placeholder='Tarif PPh Ps 21' type='text' value='' required/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_jabatan_id[]', $list_jabatan, '', '', "class='form-control form-control-sm binput4' style='width:100%;' required")) ?></td><td><input type='text' alt='integer' name='internal_honor[]' id='honor-"+bcount+"' value='' class='form-control form-control-sm honor' placeholder='Honor Perbulan' required/></td><td width='1%' align='center'><a class='btn btn-sm btn-danger action-delete' id='delete-"+auditor_id+"' href='#'><i class='fa fa-trash'></i></a></td></tr>");
				$('#form-peserta table tr:last').find('.binput1').attr('id', 'binput1-' + bcount);
				$('#form-peserta table tr:last').find('.binput2').attr('id', 'internal-golongan-' + bcount);
				$('#form-peserta table tr:last').find('.binput4').attr('id', 'internal-jabatan-' + bcount);
				$("#binput1-" + bcount).select2();
				$("#binput1-" + bcount).val(auditor_id).change();
			    $('input[type="text"]').setMask();
                $("#binput1-" + bcount).change(function() {
                    var pegawai_id = $(this).val();
                    get_data_pegawai(pegawai_id, bcount);
                });
                $("#internal-golongan-" + bcount).change(function() {
                    var golongan = $(this).val();
                    get_data_pph21(golongan, bcount);
                });
                $("#internal-jabatan-" + bcount).change(function() {
                    var jabatan = $(this).val();
                    var tahun   = $('#periode_tahun').val();
                    get_data_tarif_sk(tahun, jabatan, bcount);
                });
				get_data_pegawai(auditor_id, bcount);
				nomorCounter();
			} else {
				$('.space-pegawai-'+auditor_id).remove();
				nomorCounter();
			}
		});

		$('.action-add-eksternal').bind('click', function(e) {
			e.preventDefault();
			var bcount_eksternal = Math.floor(Math.random() * 500) + 1;
			$('#form-peserta table').append("<tr><td class='countrow' align='center' width='1%'></td><td><input name='id_auditor_eksternal[]' id='id_auditor_eksternal_"+bcount_eksternal+"' class='form-control form-control-sm' type='hidden' value=''/><input name='eksternal_nama[]' id='autocomplete-"+bcount_eksternal+"' class='form-control form-control-sm binput3' placeholder='Nama' type='text' value='' required/><td><input name='eksternal_nip[]' id='eksternal-nip-"+bcount_eksternal+"' class='form-control form-control-sm' placeholder='NIP' type='number' value=''/></td><td><input name='eksternal_npwp[]' class='form-control form-control-sm' placeholder='NPWP' type='text' value=''/></td><td><input name='eksternal_instansi[]' id='eksternal-instansi-"+bcount_eksternal+"' class='form-control form-control-sm' placeholder='Instansi' type='text' value=''/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_golongan[]', $list_golongan, '', '', "class='form-control form-control-sm binput6' style='width:100%;' required")) ?></td><td><input name='eksternal_tarif_pph21[]' id='tarifpph-"+bcount_eksternal+"' class='form-control form-control-sm' placeholder='Tarif PPh Ps 21' type='text' value='' required/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_jabatan_id[]', $list_jabatan, '', '', "class='form-control form-control-sm binput7' style='width:100%;' required")) ?></td><td><input type='text' alt='integer' name='eksternal_honor[]' id='honor-"+bcount_eksternal+"' value='' class='form-control form-control-sm honor' placeholder='Honor Perbulan' required/></td><td align='center'><a class='btn btn-sm btn-danger action-delete-eksternal' href='#'><i class='fa fa-trash'></i></a></td></tr>");
			$('#form-peserta table tr:last').find('.binput6').attr('id', 'eksternal-golongan-' + bcount_eksternal);
			$('#form-peserta table tr:last').find('.binput7').attr('id', 'eksternal-jabatan-' + bcount_eksternal);
			$('input[type="text"]').setMask();
            $("#eksternal-golongan-" + bcount_eksternal).change(function() {
                var golongan = $(this).val();
                get_data_pph21(golongan, bcount_eksternal);
            });
            $("#eksternal-jabatan-" + bcount_eksternal).change(function() {
                var jabatan = $(this).val();
                var tahun   = $('#periode_tahun').val();
                get_data_tarif_sk(tahun, jabatan, bcount_eksternal);
            });
			nomorCounter();
			generateAutocomplete(bcount_eksternal);
		});

		$("#form-peserta").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			var auditor_id = $(this).attr('id').split('-')[1];
			if ($('#form-peserta table tr').length > 1) {
				if (trdel.find('.binput1').val() || trdel.find('.binput3').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if (setuju == true) {
						trdel.closest("tr").remove();
						$('#cb-'+auditor_id).prop('checked', false);
						nomorCounter();
                        HitungTotal();
					}
				} else {
					trdel.closest("tr").remove();
					$('#cb-'+auditor_id).prop('checked', false);
					nomorCounter();
                    HitungTotal();
				}
			}
		});

		$("#form-peserta").delegate("a.action-delete-eksternal", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-peserta table tr').length > 1) {
				if (trdel.find('.binput1').val() || trdel.find('.binput3').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if (setuju == true) {
						trdel.closest("tr").remove();
						nomorCounter();
                        HitungTotal();
					}
				} else {
					trdel.closest("tr").remove();
					nomorCounter();
                    HitungTotal();
				}
			}
		});

		nomorCounter();
	});

    var $filterCheckboxes = $('.tim-kerja');
    var filterFunc = function () {
        var selectedFilters = {};

        $filterCheckboxes.filter(":checked").each(function () {
            if (!selectedFilters.hasOwnProperty(this.name)) {
                selectedFilters[this.name] = [];
            }

            selectedFilters[this.name].push(this.value);
        });

        var $filteredResults = $('.pegawai-search');

        $.each(selectedFilters, function (name, filterValues) {
            $filteredResults = $filteredResults.filter(function () {
                var matched = false,
                currentFilterValues = $(this).data("category").split(";");

                $.each(currentFilterValues, function (_, currentFilterValue) {
                    if ($.inArray(currentFilterValue, filterValues) != -1) {
                        matched = true;
                        return false;
                    }
                });

                return matched;
            });
        });

        $('.pegawai-search').hide().filter($filteredResults).show();
    };

    $filterCheckboxes.on("change", filterFunc);
</script>
