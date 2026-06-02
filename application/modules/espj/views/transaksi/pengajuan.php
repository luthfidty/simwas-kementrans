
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
	.fcdarkred {
		color: #a60009 !important;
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
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="card card-primary card-outline card-outline-tabs">
					<div class="card-header p-0 pl-2">
						<h3 class="card-title fs14" style="margin-top: 14px;margin-left: 10px;"><i class="fa fa-dot-circle-o fcgreen"></i> Silahkan pilih kegiatan dibawah ini untuk diajukan SPJ</h3>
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

	function loadContent(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/pengajuan_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana)+'/'+btoa(tipe)+'/'+btoa(tipe_sub),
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

	function loadContentNarsum(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/pengajuan_narsum_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana)+'/'+btoa(tipe)+'/'+btoa(tipe_sub),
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

	function loadContentNonperjadin(tanggal_awal, tanggal_akhir, pelaksana)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/pengajuan_nonperjadin_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana),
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

	function loadContentPaketmeeting(tanggal_awal, tanggal_akhir, pelaksana)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/pengajuan_paket_meeting_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana),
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

	function loadContentBelanjaPegawai(tanggal_awal, tanggal_akhir, pelaksana)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/pengajuan_belanja_pegawai_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana),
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

	function loadContentSK(tanggal_awal, tanggal_akhir)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/pengajuan_sk_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir),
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

	function loadContentPanjer(tanggal_awal, tanggal_akhir)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/pengajuan_panjer_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir),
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
		loadContent('<?=$tanggal_awal?>','<?=$tanggal_akhir?>','<?=$pelaksana?>','<?=$tipe?>','<?=$tipe_sub?>');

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
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			var pelaksana     = $('.pelaksana').val();
			var tipe 		  = $('.tipe').val();
			var tipe_sub 	  = $('.tipe_sub').val();
			loadContent(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub);
		});

		$('body').on('click', '#custom-tabs-narasumber-tab', function() {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			var pelaksana     = $('.pelaksana').val();
			var tipe 		  = $('.tipe').val();
			var tipe_sub 	  = $('.tipe_sub').val();
			loadContentNarsum(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub);
		});

		$('body').on('click', '#custom-tabs-nonperjadin-tab', function() {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			var pelaksana     = $('.pelaksana').val();
			loadContentNonperjadin(tanggal_awal, tanggal_akhir, pelaksana);
		});

		$('body').on('click', '#custom-tabs-paketmeeting-tab', function() {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			var pelaksana     = $('.pelaksana').val();
			loadContentPaketmeeting(tanggal_awal, tanggal_akhir, pelaksana);
		});

		$('body').on('click', '#custom-tabs-belanjapegawai-tab', function() {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			var pelaksana     = $('.pelaksana').val();
			loadContentBelanjaPegawai(tanggal_awal, tanggal_akhir, pelaksana);
		});

		$('body').on('click', '#custom-tabs-sk-tab', function() {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			loadContentSK(tanggal_awal, tanggal_akhir);
		});

		$('body').on('click', '#custom-tabs-panjer-tab', function() {
			var tanggal_awal  = $('.tanggal_awal').val();
			var tanggal_akhir = $('.tanggal_akhir').val();
			loadContentPanjer(tanggal_awal, tanggal_akhir);
		});

		$('body').on('click', '.ajukan', function() {
			var internal_id = $(this).attr('id');
			var url = '<?=site_url()?>espj/transaksi/pengajuan_detail/'+btoa(internal_id);
			window.open(url, "_self");
		});

		$('body').on('click', '.detail', function() {
			var id = $(this).attr('id');
			var exId = id.split(":");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_review/'+btoa(exId[0])+'/'+btoa(exId[1]);
			window.open(url, "_blank");
		});

		$('body').on('click', '.ajukan-narsum', function() {
			var internal_id = $(this).attr('id');
			var url = '<?=site_url()?>espj/transaksi/pengajuan_narsum_detail/'+btoa(internal_id);
			window.open(url, "_self");
		});

		$('body').on('click', '.detail-narsum', function() {
			var id = $(this).attr('id');
			var exId = id.split(":");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_narsum_review/'+btoa(exId[0])+'/'+btoa(exId[1]);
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

			loadContent(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub);
			loadContentNarsum(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub);
			loadContentNonperjadin(tanggal_awal, tanggal_akhir, pelaksana);
			loadContentPaketmeeting(tanggal_awal, tanggal_akhir, pelaksana);
			loadContentBelanjaPegawai(tanggal_awal, tanggal_akhir, pelaksana);
			loadContentSK(tanggal_awal, tanggal_akhir);
			loadContentPanjer(tanggal_awal, tanggal_akhir);
		});
	});
</script>
