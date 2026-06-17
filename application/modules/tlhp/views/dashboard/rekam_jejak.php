<style type="text/css">
	.main-sidebar {
        position: fixed !important;
        height: 100vh !important;
        overflow-y: auto !important;
    }
	/* ======= LAYOUT KHUSUS REKAM JEJAK ======= */
	dl, ol, ul { padding: 0px 0px 0px 15px; margin-top: 0; margin-bottom: 0rem; }
	p { margin-top: 0; margin-bottom: 0rem; }
	.img-circle-sm { width: 30px;height: 30px;border-radius: 10px; }
	.tvalign { vertical-align: middle !important; }
	.border-none { border: none !important; }

	/* ======= MODERNISASI UI & ANIMASI (DARI SEKRETARIAT) ======= */
	.text-overflow { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
	article.breadcrumbs { display: none; }
	.fcgrey-light { color:#ccc; }
	
	::-webkit-scrollbar { width: 8px; height: 8px; }
	::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
	::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
	::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

	.card-outline-tabs { border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border-radius: 12px; }
	.card-primary.card-outline-tabs>.card-header a.active { border-top: 4px solid #17a2b8; border-radius: 10px 10px 0 0; }
	.nav-tabs .nav-link { font-weight: 700; letter-spacing: 0.5px; padding: 12px 25px; transition: all 0.3s ease; }
	.nav-tabs .nav-link.active { color: #17a2b8 !important; background-color: #fff; }
	.nav-tabs .nav-link:hover:not(.active) { color: #17a2b8; background: #f8f9fa; border-radius: 10px 10px 0 0; }

	.btn-group { margin-bottom: 8px !important; box-shadow: 0 2px 6px rgba(0,0,0,0.03); border-radius: 8px; }
	.btn-group .btn { border: 1px solid #f1f1f1; background: #fff; transition: all 0.2s ease; border-radius: 8px !important; }
	.btn-group .btn:hover { background: #f8f9fa; transform: translateX(4px); border-color: #17a2b8; color: #17a2b8; }
	
	.table { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: none; }
	.table thead tr:first-child td { background: linear-gradient(135deg, #17a2b8, #117a8b) !important; color: white; border: none; font-weight: 600; letter-spacing: 0.5px; }
	.table thead tr:nth-child(2) td { background: #e0f3f6 !important; font-weight: 800; border-color: #bee5eb !important; color: #0c5460; }
	.table tbody tr { transition: background 0.2s; }
	.table tbody tr:hover { background-color: #f1f8fa !important; }
</style>

<?php
if ($this->auth->role_id() == 1) {
	?>
	<div id="floatmenu" class="label label-inverse">  
		<button type="button" class="btn btn-block bg-gradient-navy manage-data" title="Kelola Data Rekam Jejak"><i class="fa fa-pencil"></i></button>
	</div>
	<?php
}
?>
<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-12">
				<div class="card shadow-none border">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>

					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter-rekam-jejak"'); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun Audit</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Instansi Penerbit</label>
									<?=form_dropdown('instansi_penerbit',$list_penerbit,set_value('instansi_penerbit',isset($default['instansi_penerbit']) ? $default['instansi_penerbit'] : $instansi_penerbit),'', "id='instansi_penerbit' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Rekomendasi</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Nama</label>
									<input type="text" name="nama" value="<?=$nama?>" class="form-control form-control-sm" placeholder="Masukan nama orang yang terlibat..."/>
								</div>
							</div>
							<div class="col-sm-12">
								<button class="btn btn-sm btn-default" type="submit" value="cari" name="cari" style="width: 100%;"><img class="dnone loading-rekam-jejak-form" src="<?php echo base_url(); ?>loading.gif"> Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-12">
				<div class="card shadow-none border">
					<div class="card-body">
						<div id="space-list"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	function loadTablePlaceholder(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-none m-0 p-0">';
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
		loading += '</div>';
		loading += '</div>';

		$("#"+id_content+"").html(loading);
	}

	function loadListRekamJejak() {
		var form = $('#form-filter-rekam-jejak')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('/tlhp/dashboard/rekam_jejak_list/') ?>",
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			beforeSend: function() {
				$(".loading-rekam-jejak-form").show();
				loadTablePlaceholder('space-list');
			},
			success: function (data) {
				setTimeout(function(){
					$(".loading-rekam-jejak-form").hide();
					$('#space-list').html(data);
				}, 500);
			}
		});
	}

	$(document).ready(function () {
		loadListRekamJejak();

		$("#form-filter-rekam-jejak").on("submit", function(e) {
			loadListRekamJejak();
			e.preventDefault();
		});

		$('body').on('click', '.manage-data', function () {
			window.location.href = "<?php echo site_url(); ?>tlhp/dashboard/rekam_jejak_manage";
		});

		$('.select2').select2();
	});
</script>
