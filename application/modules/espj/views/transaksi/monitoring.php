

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
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	dl, ol, ul {
		padding-left: 1rem;
		margin-top: 0;
		margin-bottom: 0.5rem;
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
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="card card-primary card-outline card-outline-tabs">
					<div class="card-header p-0 pl-2">
						<h3 class="card-title fs14" style="margin-top: 14px;margin-left: 10px;"><i class="fa fa-dot-circle-o fcgreen"></i> Monitoring Pengajuan a.n <b><?=$users->nama?></b></h3>
						<div class="card-tools">
							<input class="form-control form-control-sm search-data" id="search" type="search" placeholder="Yuk cari kegiatan disini ..." aria-label="Yuk cari kegiatan disini ..." autocomplete="off">
						</div>
					</div>
					<div class="card-header p-0">
						<ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
							<li class="nav-item fs14">
								<a class="nav-link active" id="custom-tabs-peserta-tab" data-toggle="pill" href="#custom-tabs-peserta" role="tab" aria-controls="custom-tabs-peserta" aria-selected="true">Perjadin Pegawai</a>
							</li>
							<li class="nav-item fs14">
								<a class="nav-link" id="custom-tabs-narasumber-tab" data-toggle="pill" href="#custom-tabs-narasumber" role="tab" aria-controls="custom-tabs-narasumber" aria-selected="false">Narasumber</a>
							</li>
							<li class="nav-item fs14">
								<a class="nav-link" id="custom-tabs-nonperjadin-tab" data-toggle="pill" href="#custom-tabs-nonperjadin" role="tab" aria-controls="custom-tabs-nonperjadin" aria-selected="false">Non Perjadin</a>
							</li>
							<li class="nav-item fs14">
								<a class="nav-link" id="custom-tabs-paketmeeting-tab" data-toggle="pill" href="#custom-tabs-paketmeeting" role="tab" aria-controls="custom-tabs-paketmeeting" aria-selected="false">Paket Meeting</a>
							</li>
							<li class="nav-item fs14">
								<a class="nav-link" id="custom-tabs-belanjapegawai-tab" data-toggle="pill" href="#custom-tabs-belanjapegawai" role="tab" aria-controls="custom-tabs-belanjapegawai" aria-selected="false">Belanja Pegawai</a>
							</li>
							<li class="nav-item fs14">
								<a class="nav-link" id="custom-tabs-sk-tab" data-toggle="pill" href="#custom-tabs-sk" role="tab" aria-controls="custom-tabs-sk" aria-selected="false">Surat Keputusan<span class="ml-2 badge badge-danger">New</span></a>
							</li>
							<li class="nav-item fs14">
								<a class="nav-link" id="custom-tabs-panjer-tab" data-toggle="pill" href="#custom-tabs-panjer" role="tab" aria-controls="custom-tabs-panjer" aria-selected="false">Uang Muka<span class="ml-2 badge badge-danger">New</span></a>
							</li>
						</ul>
					</div>
					<div class="card-body content-list py-0 px-2" style="min-height: 480px;">
						<div class="tab-content" id="custom-tabs-four-tabContent">
							<div class="tab-pane fade show active" id="custom-tabs-peserta" role="tabpanel" aria-labelledby="custom-tabs-peserta-tab">
								<div id="content-list" class="mt-2"></div>
							</div>
							<div class="tab-pane fade" id="custom-tabs-narasumber" role="tabpanel" aria-labelledby="custom-tabs-narasumber-tab">
								<div id="content-list-narsum" class="mt-2"></div>
							</div>
							<div class="tab-pane fade" id="custom-tabs-nonperjadin" role="tabpanel" aria-labelledby="custom-tabs-nonperjadin-tab">
								<div id="content-list-nonperjadin" class="mt-2"></div>
							</div>
							<div class="tab-pane fade" id="custom-tabs-paketmeeting" role="tabpanel" aria-labelledby="custom-tabs-paketmeeting-tab">
								<div id="content-list-paketmeeting" class="mt-2"></div>
							</div>
							<div class="tab-pane fade" id="custom-tabs-belanjapegawai" role="tabpanel" aria-labelledby="custom-tabs-belanjapegawai-tab">
								<div id="content-list-belanjapegawai" class="mt-2"></div>
							</div>
							<div class="tab-pane fade" id="custom-tabs-sk" role="tabpanel" aria-labelledby="custom-tabs-sk-tab">
								<div id="content-list-sk" class="mt-2"></div>
							</div>
							<div class="tab-pane fade" id="custom-tabs-panjer" role="tabpanel" aria-labelledby="custom-tabs-panjer-tab">
								<div id="content-list-panjer" class="mt-2"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="card">
					<div class="card-header p-3">
						<h3 class="card-title fs14"><i class="fa fa-filter fcprimary"></i> Filter :</h3>
					</div>
					<div class="card-body fs14 p-3">
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input tanggal_awal" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input tanggal_akhir" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Pelaksana</label>
									<?=form_dropdown('pelaksana',$list_pelaksana,set_value('pelaksana',isset($default['pelaksana']) ? $default['pelaksana'] : $pelaksana),'', "id='pelaksana' class='form-control form-control-sm select2 pelaksana' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Tipe Penugasan</label>
									<?=form_dropdown('tipe',$list_tipe,set_value('tipe',isset($default['tipe']) ? $default['tipe'] : $tipe),'', "id='tipe_id' class='form-control form-control-sm select2 tipe' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Sub Tipe Penugasan</label>
									<?=form_dropdown('tipe_sub',$list_sub_tipe,set_value('tipe_sub',isset($default['tipe_sub']) ? $default['tipe_sub'] : $tipe_sub),'', "id='sub_tipe_id' class='form-control form-control-sm select2 tipe_sub' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Status</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control form-control-sm select2 status' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Status Bukti Fisik</label>
									<?=form_dropdown('status_bukti',$list_status_bukti,set_value('status_bukti',isset($default['status_bukti']) ? $default['status_bukti'] : $status_bukti),'', "id='status_bukti' class='form-control form-control-sm select2 status_bukti' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Surat Perintah Pembayaran</label>
									<?=form_dropdown('spby',$list_spby,set_value('spby',isset($default['spby']) ? $default['spby'] : $spby),'', "id='spby' class='form-control form-control-sm select2 spby' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Akun</label>
									<?=form_dropdown('akun',$list_akun,set_value('akun',isset($default['akun']) ? $default['akun'] : $akun),'', "id='akun' class='form-control form-control-sm select2 akun' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<button class="btn btn-secondary btn-sm fw800 fcwhite" type="button" value="cari" name="cari" id="cari" style="width: 100%;border-color: #0194f3;background: #0194f3;"><i class="fa fa-search"></i> Cari Kegiatan</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	function placeholderList(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 px-0 pt-4 pb-2">';
		loading += '<div class="ph-item border-none m-0 p-0">';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	function loadContent(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub, status, status_bukti, spby, akun)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/monitoring_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana)+'/'+btoa(tipe)+'/'+btoa(tipe_sub)+'/'+btoa(status)+'/'+btoa(status_bukti)+'/'+btoa(spby)+'/'+btoa(akun),
			dataType: 'html',
			beforeSend: function() {
				placeholderList("content-list");
			},
			success: function(data) {
				setTimeout(function() {
					$('#content-list').html(data);
				}, 200);
			},
		});
	}

	function loadContentNarsum(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub, status, spby, akun)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/monitoring_narsum_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana)+'/'+btoa(tipe)+'/'+btoa(tipe_sub)+'/'+btoa(status)+'/'+btoa(spby)+'/'+btoa(akun),
			dataType: 'html',
			beforeSend: function() {
				placeholderList("content-list-narsum");
			},
			success: function(data) {
				setTimeout(function() {
					$('#content-list-narsum').html(data);
				}, 200);
			},
		});
	}

	function loadContentNonperjadin(tanggal_awal, tanggal_akhir, pelaksana_id, status, status_bukti, spby, akun)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/monitoring_nonperjadin_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana_id)+'/'+btoa(status)+'/'+btoa(status_bukti)+'/'+btoa(spby)+'/'+btoa(akun),
			dataType: 'html',
			beforeSend: function() {
				placeholderList("content-list-nonperjadin");
			},
			success: function(data) {
				setTimeout(function() {
					$('#content-list-nonperjadin').html(data);
				}, 200);
			},
		});
	}

	function loadContentPaketmeeting(tanggal_awal, tanggal_akhir, pelaksana_id, status, status_bukti, spby, akun)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/monitoring_paket_meeting_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana_id)+'/'+btoa(status)+'/'+btoa(status_bukti)+'/'+btoa(spby)+'/'+btoa(akun),
			dataType: 'html',
			beforeSend: function() {
				placeholderList("content-list-paketmeeting");
			},
			success: function(data) {
				setTimeout(function() {
					$('#content-list-paketmeeting').html(data);
				}, 200);
			},
		});
	}

	function loadContentBelanjaPegawai(tanggal_awal, tanggal_akhir, pelaksana_id, status)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/monitoring_belanja_pegawai_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana_id)+'/'+btoa(status),
			dataType: 'html',
			beforeSend: function() {
				placeholderList("content-list-belanjapegawai");
			},
			success: function(data) {
				setTimeout(function() {
					$('#content-list-belanjapegawai').html(data);
				}, 200);
			},
		});
	}

	function loadContentSK(tanggal_awal, tanggal_akhir, status, spby)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/monitoring_sk_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(status)+'/'+btoa(spby),
			dataType: 'html',
			beforeSend: function() {
				placeholderList("content-list-sk");
			},
			success: function(data) {
				setTimeout(function() {
					$('#content-list-sk').html(data);
				}, 200);
			},
		});
	}

	function loadContentPanjer(tanggal_awal, tanggal_akhir, status, spby)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/monitoring_panjer_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(status)+'/'+btoa(spby),
			dataType: 'html',
			beforeSend: function() {
				placeholderList("content-list-panjer");
			},
			success: function(data) {
				setTimeout(function() {
					$('#content-list-panjer').html(data);
				}, 200);
			},
		});
	}

	$(document).ready(function () {
		loadContent('<?=$tanggal_awal?>','<?=$tanggal_akhir?>','<?=$pelaksana?>','<?=$tipe?>','<?=$tipe_sub?>','<?=$status?>','<?=$status_bukti?>','<?=$spby?>','<?=$akun?>');

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tipe_id').on('change', function() {
			var tipe_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/get_sub_tipe')?>",
				dataType: "json",
				data: {tipe_id: tipe_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#sub_tipe_id').html(html);
				},
			});
		});

		$('body').on('click', '#custom-tabs-peserta-tab', function() {
			var tanggal_awal  = $(".tanggal_awal").val();
			var tanggal_akhir = $(".tanggal_akhir").val();
			var pelaksana     = $(".pelaksana").val();
			var tipe          = $(".tipe").val();
			var tipe_sub      = $(".tipe_sub").val();
			var status        = $(".status").val();
			var status_bukti  = $(".status_bukti").val();
			var spby          = $(".spby").val();
			var akun          = $(".akun").val();

			loadContent(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub, status, status_bukti, spby, akun);
			
		});

		$('body').on('click', '#custom-tabs-narasumber-tab', function() {
			var tanggal_awal  = $(".tanggal_awal").val();
			var tanggal_akhir = $(".tanggal_akhir").val();
			var pelaksana     = $(".pelaksana").val();
			var tipe          = $(".tipe").val();
			var tipe_sub      = $(".tipe_sub").val();
			var status        = $(".status").val();
			var status_bukti  = $(".status_bukti").val();
			var spby          = $(".spby").val();
			var akun          = $(".akun").val();

			loadContentNarsum(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub, status, spby, akun);
		});

		$('body').on('click', '#custom-tabs-nonperjadin-tab', function() {
			var tanggal_awal  = $(".tanggal_awal").val();
			var tanggal_akhir = $(".tanggal_akhir").val();
			var pelaksana     = $(".pelaksana").val();
			var tipe          = $(".tipe").val();
			var tipe_sub      = $(".tipe_sub").val();
			var status        = $(".status").val();
			var status_bukti  = $(".status_bukti").val();
			var spby          = $(".spby").val();
			var akun          = $(".akun").val();

			loadContentNonperjadin(tanggal_awal, tanggal_akhir, pelaksana, status, status_bukti, spby, akun);
		});

		$('body').on('click', '#custom-tabs-paketmeeting-tab', function() {
			var tanggal_awal  = $(".tanggal_awal").val();
			var tanggal_akhir = $(".tanggal_akhir").val();
			var pelaksana     = $(".pelaksana").val();
			var tipe          = $(".tipe").val();
			var tipe_sub      = $(".tipe_sub").val();
			var status        = $(".status").val();
			var status_bukti  = $(".status_bukti").val();
			var spby          = $(".spby").val();
			var akun          = $(".akun").val();

			loadContentPaketmeeting(tanggal_awal, tanggal_akhir, pelaksana, status, status_bukti, spby, akun);
		});

		$('body').on('click', '#custom-tabs-belanjapegawai-tab', function() {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			var pelaksana     = $('.pelaksana').val();
			var status        = $(".status").val();
			loadContentBelanjaPegawai(tanggal_awal, tanggal_akhir, pelaksana, status);
		});

		$('body').on('click', '#custom-tabs-sk-tab', function() {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			var status        = $(".status").val();
			var spby          = $(".spby").val();
			loadContentSK(tanggal_awal, tanggal_akhir, status, spby);
		});

		$('body').on('click', '#custom-tabs-panjer-tab', function() {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			var status        = $(".status").val();
			var spby          = $(".spby").val();
			loadContentPanjer(tanggal_awal, tanggal_akhir, status, spby);
		});

		$('body').on('click', '.detail', function() {
			var id = $(this).attr('id');
			var exId = id.split(":");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_review/'+btoa(exId[0])+'/'+btoa(exId[1]);
			window.open(url, "_blank");
		});

		$('body').on('click', '.detail-narsum', function() {
			var id = $(this).attr('id');
			var exId = id.split(":");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_narsum_review/'+btoa(exId[0])+'/'+btoa(exId[1]);
			window.open(url, "_blank");
		});

		$('body').on('click', '.download-spj', function() {
			var id = $(this).attr('id');
			var exId = id.split(":");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_cetak_single/'+btoa(exId[0])+'/'+btoa(exId[1])+'/'+btoa(exId[2]);
			window.open(url, "_blank");
		});

		$('body').on('click', '.detail-nonperjadin', function() {
			var id = $(this).attr('id');
			var url = '<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/'+btoa(id);
			window.open(url, "_blank");
		});

		$('body').on('click', '.detail-paketmeeting', function() {
			var id = $(this).attr('id');
			var url = '<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/'+btoa(id);
			window.open(url, "_blank");
		});

		$('body').on('click', '.detail-belanjapegawai', function() {
			var id = $(this).attr('id');
			var url = '<?=site_url()?>espj/transaksi/pengajuan_belanja_review/'+btoa(id);
			window.open(url, "_blank");
		});

		$('body').on('click', '.detail-sk', function() {
			var id = $(this).attr('id');
			var url = '<?=site_url()?>espj/transaksi/pengajuan_sk_review/'+btoa(id);
			window.open(url, "_blank");
		});

		$('body').on('click', '.detail-panjer', function() {
			var id = $(this).attr('id');
			var url = '<?=site_url()?>espj/transaksi/pengajuan_panjer_review/'+btoa(id);
			window.open(url, "_blank");
		});

		$('#cari').on('click', function() {
			var tanggal_awal  = $(".tanggal_awal").val();
			var tanggal_akhir = $(".tanggal_akhir").val();
			var pelaksana     = $(".pelaksana").val();
			var tipe          = $(".tipe").val();
			var tipe_sub      = $(".tipe_sub").val();
			var status        = $(".status").val();
			var status_bukti  = $(".status_bukti").val();
			var spby          = $(".spby").val();
			var akun          = $(".akun").val();

			loadContent(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub, status, status_bukti, spby, akun);
			loadContentNarsum(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub, status, spby, akun);
			loadContentNonperjadin(tanggal_awal, tanggal_akhir, pelaksana, status, status_bukti, spby, akun);
			loadContentPaketmeeting(tanggal_awal, tanggal_akhir, pelaksana, status, status_bukti, spby, akun);
			loadContentBelanjaPegawai(tanggal_awal, tanggal_akhir, pelaksana, status);
			loadContentSK(tanggal_awal, tanggal_akhir, status, spby);
			loadContentPanjer(tanggal_awal, tanggal_akhir, status, spby);
		});
	});
</script>
