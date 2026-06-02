
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<style>
	.dnone {
		display:none;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-none border ffRoboto mb-0">
					<div class="card-header">
						<div class="form-group d-inline-flex mr-2 mb-0">
                            <h4 class="fw800 mb-0" style="font-family:system-ui;"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?></h4>
                        </div>
                        <div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('bulan',$list_bulan,set_value('bulan',isset($default['bulan']) ? $default['bulan'] : $bulan),'', "id='bulan' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex ml-2 mb-0">
							<button type="button" class="btn fs14 btn-sm btn-default cari" title="Cari"><i class="fa fa-search"></i> Cari</button>
						</div>
						<?php
						if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26) {
							?>
							<div class="form-group d-inline-flex ml-2 mb-0">
								<button type="button" class="btn fs14 btn-sm btn-success manage" title="Manage"><i class="fa fa-pencil"></i> Manage</button>
							</div>
							<?php
						}
						?>
					</div>
					<div class="card-body fs14">
                        <div id="list-content"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	function placeholderList(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-none m-0 p-0" style="padding: 10px;">';
		loading += '<div class="ph-col-12 mb-0 mt-2">';
		loading += '<div class="ph-picture mb-0"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	function loadList() {
        var bulan     = $('#bulan').val();
        var tahun     = $('#tahun').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_rekomendasi_list',
			dataType: 'html',
			data: {
				bulan: bulan, 
				tahun: tahun, 
			},
			beforeSend: function() {
				placeholderList("list-content");
			},
			success: function(dt) {
				$('#list-content').html(dt);
			}
		});
	}

	function loadManage() {
        var bulan     = $('#bulan').val();
        var tahun     = $('#tahun').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_rekomendasi_manage',
			dataType: 'html',
			data: {
				bulan: bulan, 
				tahun: tahun, 
			},
			beforeSend: function() {
				placeholderList("list-content");
			},
			success: function(dt) {
				$('#list-content').html(dt);
			}
		});
	}

	$(document).ready(function () {
		loadList();

        $('body').on('click', '.cari', function(e) {
		    loadList();
			e.preventDefault();
		});

		$('body').on('click', '.manage', function(e) {
		    loadManage();
			e.preventDefault();
		});
	});
</script>