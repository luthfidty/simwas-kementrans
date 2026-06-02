
<style>
    .bg-heavy {
        background:#566075;
        color:white;
    }
    .hiddenRow {
		padding: 0 0px !important;
		background-color: white;
		font-size: 14px;
		border: none !important;
	}
	.dnone {
		display: none;
	}
    .tr-hover:hover {
        background:#445485;
        color:white;
    }
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<div class="form-group d-inline-flex mr-2 mb-0">
                            <h4 class="fw800 mb-0" style="font-family:system-ui;"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?></h4>
                        </div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('unit_risiko',$list_unit_risiko,set_value('unit_risiko',isset($default['unit_risiko']) ? $default['unit_risiko'] : $unit_risiko),'', "id='unit_risiko' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm'")?>
						</div>
                        <div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('level',$list_level,set_value('level',isset($default['level']) ? $default['level'] : $level),'', "id='level' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex ml-2 mb-0">
                            <input type="hidden" id="eselon_id" value=""/>
							<button type="button" class="btn fs14 btn-sm btn-default cari" title="Cari"><i class="fa fa-search"></i> Cari</button>
						</div>
					</div>
					<div class="card-body fs14">
                        <div class="row">
			                <div class="col-sm-12" id="space-unit-risiko">
                                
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

	function loadListUnit() {
        var unit_risiko = $('#unit_risiko').val();
        var tahun       = $('#tahun').val();
        var level       = $('#level').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/manajemen/potensi_pkpt_unit',
			dataType: 'html',
			data: {
				unit_risiko: unit_risiko, 
				tahun: tahun, 
				level: level, 
			},
			beforeSend: function() {
				placeholderList("space-unit-risiko");
			},
			success: function(dt) {
				$('#space-unit-risiko').html(dt);
			}
		});
	}

	$(document).ready(function () {
        $('body').on('click', '.cari', function(e) {
		    loadListUnit();
			e.preventDefault();
		});
	});
</script>