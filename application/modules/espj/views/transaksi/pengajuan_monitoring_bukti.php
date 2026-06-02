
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
		vertical-align: middle !important;
	}
	dl, ol, ul {
		padding-left: 1rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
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
	.bukti-spj {
		border-bottom: 1px dashed #b2b2b2;
	}
	.bukti-spj:hover {
		background: aliceblue;
		cursor: pointer;
	}
	.card-primary.card-outline-tabs>.card-header a.active {
		color: #212529;
		border-top: 3px solid #212529;
		font-weight: 800;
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

	.form-control-xs {
		height: calc(1.4125rem);
    padding: 0.15rem 0.15rem;
    font-size: 10px;
		font-weight: 800;
    line-height: 1.5;
    border-radius: 0.2rem;
	}

  .fs22 {
    font-size: 22px;
  }

  .cpointer {
    cursor: pointer;
  }

  .circle-indicator {
		width: 10px;
		height: 10px;
    border-radius: 50px;
		display: inline-block;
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

  .alert-yellow {
		-webkit-animation: yellow 1000ms infinite;
		-moz-animation: yellow 1000ms infinite;
		-o-animation: yellow 1000ms infinite;
		animation: yellow 1000ms infinite;
	}

	@-webkit-keyframes yellow {
		0% { background-color: #dbc821; -webkit-box-shadow: 0 0 3px #dbc821; }
		50% { background-color: #ffeb3b; -webkit-box-shadow: 0 0 20px #ffeb3b; }
		100% { background-color: #dbc821; -webkit-box-shadow: 0 0 3px #dbc821; }
	}

	@-moz-keyframes yellow {
		0% { background-color: #dbc821; -moz-box-shadow: 0 0 3px #dbc821; }
		50% { background-color: #ffeb3b; -moz-box-shadow: 0 0 20px #ffeb3b; }
		100% { background-color: #dbc821; -moz-box-shadow: 0 0 3px #dbc821; }
	}

	@-o-keyframes yellow {
		0% { background-color: #dbc821; box-shadow: 0 0 3px #dbc821; }
		50% { background-color: #ffeb3b; box-shadow: 0 0 20px #ffeb3b; }
		100% { background-color: #dbc821; box-shadow: 0 0 3px #dbc821; }
	}

	@keyframes yellow {
		0% { background-color: #dbc821; box-shadow: 0 0 3px #dbc821; }
		50% { background-color: #ffeb3b; box-shadow: 0 0 20px #ffeb3b; }
		100% { background-color: #dbc821; box-shadow: 0 0 3px #dbc821; }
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

	.bg-pink {
    background-color: #ffebea!important;
	}

	.bg-greenlight {
		background-color: #d4ffde!important;
	}
</style>
<section class="content ffRoboto fw200">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="card box-border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs14 mt-2"><i class="fa fa-info mr-1 fcred"></i> Silahkan checklist bukti fisik masing-masing pertanggungjawaban dibawah ini.</h3>
						<div class="card-tools">
							<div class="btn-group" role="group" aria-label="Basic example">
								<button type="button" class="btn btn-sm btn-default refresh-bukti" title="Muat Ulang"><i class="fas fa-refresh"></i></button>
								<button type="button" class="btn btn-sm btn-default cetak-bukti" title="Cetak Semua Penyerahan Bukti Fisik"><i class="fas fa-print"></i></button>
							</div>
						</div>
					</div>
					<div class="card-body fs14 content-list pb-0" style="overflow: auto;">
						<div class="form-group row mb-0">
							<label class="col-sm-3">Tahun Anggaran</label>
							<div class="col-sm-2">
								<p class="fcgrey fw200"><?=$header->tahun_anggaran?></p>
							</div>
						</div>
						<div class="form-group row mb-0">
							<label class="col-sm-3">Kode Pengajuan</label>
							<div class="col-sm-4">
								<p class="fcgrey fw200"><?=$header->kode_pengajuan?></p>
							</div>
						</div>
						<div class="form-group row mb-2">
							<label class="col-sm-3">Uraian SPJ</label>
							<div class="col-sm-9">
								<p class="fcgrey fw200"><?=$header->uraian?></p>
							</div>
						</div>
						<div class="form-group row mb-3">
							<label class="col-sm-3">Tanggal Pelaksanaan</label>
							<div class="col-sm-9" style="align-self: center;"><button type="button" class="btn btn-sm btn-tool fcdarkblue" style="background: #e8e8e8;"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></button></div>
						</div>
						<?php
						if ($detail_pelaksana && $pelaksana_id != 'ALL')
						{
						?>
						<div class="form-group row mb-0">
										<label class="col-sm-3">Angkutan Transportasi</label>
										<div class="col-sm-4">
											<p class="fcgrey fw200"><?=$detail_pelaksana[0]->angkutan?></p>
										</div>
									</div>
									<div class="form-group row mb-0">
										<label class="col-sm-3">Lokasi Tujuan</label>
										<div class="col-sm-3">
												<?php
												if ($detail->jenis_perjadin == 1)
												{
													?>
													<p class="fcgrey fw200"><?=$detail_pelaksana[0]->negara_nama?></p>
													<?php
												}
												else
												{
													?>
													<p class="fcgrey fw200"><?=$detail_pelaksana[0]->provinsi?><?php if ($detail_pelaksana[0]->kabkota != '') { echo ", ".$detail_pelaksana[0]->kabkota; } ?></p>
													<?php
												}
												?>
										</div>
									</div>
						<?php
						}
						else
						{
						?>
						<div class="form-group row mb-0">
										<label class="col-sm-3">Angkutan Transportasi</label>
										<div class="col-sm-4">
											<p class="fcgrey fw200"><?=$detail_pelaksana2[0]->angkutan?></p>
										</div>
									</div>
									<div class="form-group row mb-0">
										<label class="col-sm-3">Lokasi Tujuan</label>
										<div class="col-sm-3">
												<?php
												if ($detail->jenis_perjadin == 1)
												{
													?>
													<p class="fcgrey fw200"><?=$detail_pelaksana[0]->negara_nama?></p>
													<?php
												}
												else
												{
													?>
													<p class="fcgrey fw200"><?=$detail_pelaksana[0]->provinsi?><?php if ($detail_pelaksana[0]->kabkota != '') { echo ", ".$detail_pelaksana[0]->kabkota; } ?></p>
													<?php
												}
												?>
										</div>
									</div>
						<?php
						}
						?>
            <hr class="hr-dash mt-0 mb-2">
            <div class="form-group row mb-1">
							<label class="col-sm-5 mb-0" style="align-self: center;">
                <span><b>Indikator : </b></span>
                <span class="alert-success circle-indicator ml-1"></span> <i class="fcgrey">Sudah Lengkap</i>
                <span class="alert-yellow circle-indicator ml-2"></span> <i class="fcgrey">Sebagian</i>
                <span class="alert-danger circle-indicator ml-2"></span> <i class="fcgrey">Belum Diterima</i>
              </label>
              <label class="col-sm-1"><b class="float-right mt-1">Status : </b></label>
              <div class="col-sm-2">
                <?= form_dropdown('indikator_bukti', $list_indikator_bukti, set_value('indikator_bukti', isset($default['indikator_bukti']) ? $default['indikator_bukti'] : $indikator_bukti), '', "id='indikator_bukti' class='filter-indikator form-control form-control-sm select2' style='width: 100%;' required") ?>
              </div>
              <label class="col-sm-1"><b class="float-right mt-1">Pelaksana : </b></label>
							<div class="col-sm-3">
                <?= form_dropdown('pelaksana_id', $list_pelaksana, set_value('pelaksana_id', isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id), '', "id='pelaksana_id' class='filter-pelaksana form-control form-control-sm select2' style='width: 100%;' required") ?>
              </div>
						</div>
						<div class="form-group row mb-2" id="space-result" style="min-height:300px;">
                <!-- Isi Content By Ajax -->
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="row">
          <div class="col-12">
						<div class="row">
							<div class="col-sm-12">
								<button class="btn btn-sm bg-orange action-kembali mb-3 fw800" type="button" value="kembali" name="kembali" style="width: 100%;color: white!important;">Kembali</button>
							</div>
						</div>
					</div>
          <?php
          if ($detail_pelaksana && $pelaksana_id != 'ALL')
          {
            ?>
            <div class="col-12">
  						<div class="row">
  							<div class="col-sm-12">
  								<button class="btn btn-sm btn-outline-warning btn-block action-manage-lampiran mb-3 fw800 fcorange" type="button" value="manage_lampiran" name="manage_lampiran">Manage Bukti Pertanggungjawaban</button>
  							</div>
  						</div>
  					</div>
            <div class="col-12">
  						<span class="fw800 fs14"><i class="fa fa-user-o fcgreen mr-1 fs12"></i> Pelaksana</span>
  						<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;display: block;">
  							<img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm">
  							<span class="fcgreen fw600 fs14 ml-1" style="width:fit-content;"><?=$detail_pelaksana[0]->nama?></span>
  						</div>
  					</div>
            <?php
          }
          ?>
          <div class="col-12">
            <span class="fw800 fs14"><i class="fa fa-check-square-o fcgreen mr-1 fs12"></i> Status Penyerahan Bukti</span>
            <div class="card <?=$status_bukti_color?> p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
              <span class="fw800" style="font-family: 'Source Sans Pro';text-align-last: center;font-size: 20px;"><?=$status_bukti?></span>
            </div>
          </div>
					<?php
					if ($detail)
					{
						?>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-dot-circle-o fcgreen mr-1"></i> Nomor Surat Tugas</span>
							<div class="card p-2 mt-1 box-border shadow-none">
								<span class="fcgrey fs14"><a class="open-st fw800" style="cursor: pointer;color: green;"><?=$detail->nomor_st?></a></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-building-o fcgreen mr-1"></i> Satuan Kerja</span>
							<div class="card p-2 mt-1 box-border shadow-none">
								<span class="fcgrey fs14"><?=$detail->pelaksana?></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fas fa-tags fcgreen mr-1 fs12"></i> Tipe Penugasan</span>
							<div class="card p-2 mt-1 box-border shadow-none">
								<span class="fcgrey fs14"><?=$detail->tipe_pengawasan?> - <?=$detail->sub_tipe_pengawasan?></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1"></i> Rincian Kegiatan</span>
							<div class="card width-available shadow-none box-border mt-1">
								<div class="card-header pd0">
									<div class="row m-0">
										<div class="col-12">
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
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-bullseye fcgreen mr-1 fs12"></i> Status Laporan</span>
							<div class="card box-border shadow-none p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
								<span class="fw800" style="color: <?=$status_laporan_color?>;font-family: 'Source Sans Pro';text-align-last: center;font-size: 20px;"><?=$status_laporan?></span>
							</div>
							<div class="card card-primary card-outline card-outline-tabs mt-1 fs14" style="box-shadow: none;border: 2px solid #dee2e6;">
								<div class="card-header p-0 border-bottom-0">
									<ul class="nav nav-tabs" id="laporan-tab" role="tablist">
										<li class="nav-item">
											<a class="nav-link fcgrey active" id="laporan-tugas-tab" data-toggle="pill" href="#laporan-tugas" role="tab" aria-controls="laporan-tugas" aria-selected="true">Laporan Penugasan</a>
										</li>
										<li class="nav-item">
											<a class="nav-link fcgrey" id="laporan-pendukung-tab" data-toggle="pill" href="#laporan-pendukung" role="tab" aria-controls="laporan-pendukung" aria-selected="false">File Pendukung</a>
										</li>
									</ul>
								</div>
								<div class="card-body p-0 fs14 fcgrey">
									<div class="tab-content" id="laporan-tabContent">
										<div class="tab-pane fade show active" id="laporan-tugas" role="tabpanel" aria-labelledby="laporan-tugas-tab">
											<?php
											if ($detail_laporan)
											{
												?>
												<table class="table table-sm mb-0" style="word-break: break-all;">
													<tbody>
														<?php
														foreach ($detail_laporan as $row_laporan)
														{
															?>
															<tr>
																<td class="p-2">
																	<i class="ion-android-attach mr-1"></i><a href="<?=base_url().'uploads/lampiran/'.$row_laporan->file_pendukung?>" target="_blank"><?=$row_laporan->file_pendukung?> <?php if (trim($row_laporan->keterangan) != '') { ?><i class="fcgrey">(<?=$row_laporan->keterangan?>)</i><?php } ?></a>
																</td>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
												<?php
											}
											else
											{
												if ($detail_draft_laporan)
												{
													?>
													<table class="table table-sm mb-0" style="word-break: break-all;">
														<tbody>
															<?php
															foreach ($detail_draft_laporan as $row_draft_laporan)
															{
																?>
																<tr>
																	<td class="p-2">
																		<i class="ion-android-attach mr-1"></i><span class="badge badge-warning">DRAFT</span> <a href="<?=base_url().'uploads/lampiran/'.$row_draft_laporan->file_pendukung?>" target="_blank"><?=$row_draft_laporan->file_pendukung?> <?php if (trim($row_draft_laporan->keterangan) != '') { ?><i class="fcgrey">(<?=$row_draft_laporan->keterangan?>)</i><?php } ?></a>
																	</td>
																</tr>
																<?php
															}
															?>
														</tbody>
													</table>
													<?php
												}
												else
												{
													?>
													<center>
														<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> Laporan penugasan belum tersedia</h6>
													</center>
													<?php
												}
											}
											?>
										</div>
										<div class="tab-pane fade" id="laporan-pendukung" role="tabpanel" aria-labelledby="laporan-pendukung-tab">
											<?php
											if ($detail_pendukung)
											{
												?>
												<table class="table table-sm mb-0" style="word-break: break-all;">
													<tbody>
														<?php
														foreach ($detail_pendukung as $row_pendukung)
														{
															?>
															<tr>
																<td class="p-2">
																	<i class="ion-android-attach mr-1"></i><a href="<?=base_url().'uploads/lampiran/'.$row_pendukung->file_pendukung?>" target="_blank"><?=$row_pendukung->file_pendukung?> <?php if (trim($row_pendukung->keterangan) != '') { ?><i class="fcgrey">(<?=$row_pendukung->keterangan?>)</i><?php } ?></a>

																</td>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
												<?php
											}
											else
											{
												?>
												<center>
													<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> File pendukung belum tersedia</h6>
												</center>
												<?php
											}
											?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php
					}
					?>
					<div class="col-12">
						<span class="fw800 fs14"><i class="fas fa-history fcgreen mr-1 fs12"></i> Histori Pengajuan SPJ</span>
						<div class="card box-border shadow-none p-0 mt-1" style="max-height: 400px;overflow: auto;">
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
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
    const Toast = Swal.mixin({
      toast: true,
      position: 'bottom-end',
      showConfirmButton: false,
      timer: 3000
    });

    load_result();

    // REFRESH
    $('body').on('click', '.refresh-bukti', function() {
      load_result();
		});

		// CETAK BUKTI PELAKSANA
		$('body').on('click', '.cetak-bukti', function() {
			window.open("<?php echo site_url();?>espj/transaksi/pengajuan_monitoring_bukti_cetak/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/<?=base64_encode($pelaksana_id)?>/<?=base64_encode($indikator_bukti)?>","_blank");
		});

		// OPEN RINCIAN TANGGAL
		$('body').on('click', '.open-tanggal', function() {
			var spj_pelaksana_id = $(this).attr("id");
			$('#space-'+spj_pelaksana_id).show();
		});

		$('body').on('click', '.terima-bukti', function() {
			<?php
			if ($this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 28 || $this->auth->user_id() == 582)
			{
				?>
				var exid 			 = $(this).attr("id").split(":");
				var spj_id 			 = exid[0];
				var spj_pelaksana_id = exid[1];
				var lampiran_id 	 = exid[2];
				var pelaksana_id     = $('#pelaksana_id').val();
				if (spj_pelaksana_id == 'ALL' && pelaksana_id != 'ALL') {
					spj_pelaksana_id = pelaksana_id;
				}
				$.ajax({
					type: 'POST',
					url: '<?php echo site_url();?>espj/transaksi/pengajuan_monitoring_bukti_penerima',
					dataType: 'html',
					data: {
						spj_id: spj_id, 
						spj_pelaksana_id: spj_pelaksana_id, 
						lampiran_id: lampiran_id, 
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
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Tidak bisa akses dikarenakan bukan KEUANGAN'
				});
				<?php
			}
			?>
		});

		$('body').on('click', '.terima-bukti-pic', function() {
			<?php
			if ($this->auth->user_id() == $header->pic_bukti_id || $this->auth->user_id() == 582)
			{
				?>
				var exid  = $(this).attr("id").split(":");
				var spj_id 			 = exid[0];
				var spj_pelaksana_id = exid[1];
				var lampiran_id 	 = exid[2];
				var jenis 			 = exid[3];
				var pelaksana_id     = $('#pelaksana_id').val();
				if (spj_pelaksana_id == 'ALL' && pelaksana_id != 'ALL') {
					spj_pelaksana_id = pelaksana_id;
				}
				$.ajax({
					type: 'POST',
					url: '<?php echo site_url();?>espj/transaksi/pengajuan_monitoring_bukti_pic',
					dataType: 'json',
					data: {
						spj_id: spj_id, 
						spj_pelaksana_id: spj_pelaksana_id, 
						lampiran_id: lampiran_id, 
						jenis: jenis, 
					},
					success: function (data) {
						if (data.status == 'success')
						{
							load_result();
						}
						Toast.fire({
							icon: data.status,
							title: data.msg
						});
					}
				});
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Tidak bisa akses dikarenakan bukan PIC BUKTI'
				});
				<?php
			}
			?>
		});

    	$('body').on('change', '.ubah-pic', function() {
			var spj_id       = '<?=$spj_id?>';
      		var pic_bukti_id = $(this).val();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/change_pic_lampiran/'+btoa(spj_id)+'/'+btoa(pic_bukti_id),
				dataType: 'json',
				success: function (data) {
					if (data.status == 'success')
					{
						load_result();
					}
					Toast.fire({
						icon: data.status,
						title: data.msg
					});
				}
			});
		});

    	$('body').on('change', '.filter-pelaksana', function() {
      		var pelaksana_id = $(this).val();
      		window.location.href = "<?php echo site_url();?>espj/transaksi/pengajuan_monitoring_bukti/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/"+btoa(pelaksana_id)+'/<?=base64_encode($indikator_bukti)?>';
		});

    	$('body').on('change', '.filter-indikator', function() {
      		var indikator_bukti = $(this).val();
      		window.location.href = "<?php echo site_url();?>espj/transaksi/pengajuan_monitoring_bukti/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/<?=base64_encode($pelaksana_id)?>/"+btoa(indikator_bukti);
		});

    	$('body').on('click', '.signature-pic', function() {
      		var pic_bukti_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_signature_pic_bukti/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/'+btoa(pic_bukti_id),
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

		// OPEN ST
		$('.open-st').on('click', function() {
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

		$('.action-kembali').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>espj/transaksi/pengajuan_review/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>");
		});

    	$('.action-manage-lampiran').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>espj/transaksi/pengajuan_upload/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/<?=base64_encode($pelaksana_id)?>");
		});
	});

  	function load_result()
  	{
    	$.ajax({
      		url: '<?php echo site_url();?>espj/transaksi/pengajuan_monitoring_bukti_list/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/<?=base64_encode($pelaksana_id)?>/<?=base64_encode($indikator_bukti)?>',
      		dataType: 'html',
			// beforeSend: function() {
			//   $('#space-result').block({
					// 		css: {
					// 			border: 'none',
					// 			backgroundColor: '#000',
					// 			'-webkit-border-radius': '10px',
					// 			'-moz-border-radius': '10px',
					// 			opacity: .5,
					// 			color: '#fff',
					// 			fontSize:'22px'
					// 		},
					// 		message: 'Please Waiting ...'
					// 	});
			// },
      		success: function (data) {
				setTimeout(function(){
					// $('#space-result').unblock();
					$('#space-result').html(data);
				}, 0);
      		}
    	});
  	}
</script>
