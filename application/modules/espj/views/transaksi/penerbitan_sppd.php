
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
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="card-header pl-0 pr-0 pb-2">
					<h3 class="card-title fs14 width-available" style="margin-top: 14px;">
						<span class="card-header-title"><i class="fa fa-dot-circle-o fcgreen"></i> Silahkan pilih kegiatan dibawah ini untuk di terbitkan SPPD</span>
						<div class="float-right">
							<input class="form-control form-control-sm" id="search" type="search" placeholder="Yuk cari kegiatan disini ..." aria-label="Yuk cari kegiatan disini ..." autocomplete="off">
						</div>
					</h3>
				</div>
				<div class="card-body content-list pd0" style="min-height: 480px;">
					<div id="content-list" class="mt-2"></div>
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
	function loadContent(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>espj/transaksi/penerbitan_sppd_list/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(pelaksana)+'/'+btoa(tipe)+'/'+btoa(tipe_sub),
			dataType: 'html',
			beforeSend: function() {
				$('.content-list').block({
					css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff',
						fontSize:'22px'
					},
					message: 'Please Waiting ...'
				});
			},
			success: function(data) {
				setTimeout(function() {
					$('.content-list').unblock();
					$('#content-list').html(data);
				}, 500);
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

		$('body').on('click', '.action-detail', function() {
			var internal_id = $(this).attr('id');
			var url = '<?=site_url()?>espj/transaksi/penerbitan_sppd_review/'+btoa(internal_id);
			window.open(url, "_blank");
		});

		$('#cari').on('click', function() {
			var tanggal_awal  = $(".tanggal_awal").val();
			var tanggal_akhir = $(".tanggal_akhir").val();
			var pelaksana     = $(".pelaksana").val();
			var tipe          = $(".tipe").val();
			var tipe_sub      = $(".tipe_sub").val();

			loadContent(tanggal_awal, tanggal_akhir, pelaksana, tipe, tipe_sub);
		});
	});
</script>
