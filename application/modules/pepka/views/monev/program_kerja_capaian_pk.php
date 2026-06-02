
<style>
    .bg-navy-light {
        background:#445485;
        color:white;
    }
    .bg-navy-light:hover {
        background:#445485;
        color:white;
    }
	.table-ringkas td {
		border-top: 0px solid #808080;
		border-right: 6px solid white;
		border-bottom: 5px solid white;
	}
	.card-body.p-0 .table tbody>tr>td:last-of-type, .card-body.p-0 .table tbody>tr>th:last-of-type, .card-body.p-0 .table thead>tr>td:last-of-type, .card-body.p-0 .table thead>tr>th:last-of-type {
		padding-right: 0.3rem;
	}
	.card-body.p-0 .table tbody>tr>td:first-of-type, .card-body.p-0 .table tbody>tr>th:first-of-type, .card-body.p-0 .table thead>tr>td:first-of-type, .card-body.p-0 .table thead>tr>th:first-of-type {
		padding-left: 0.3rem;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<div class="form-group d-inline-flex mr-2 mb-0">
                            <h4 class="fw800 mb-0" style="font-family:system-ui;"><i class="fa fa-angle-double-right mr-2"></i>Target dan Capaian Perjanjian Kinerja</h4>
                        </div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('kategori',$list_kategori,set_value('kategori',isset($default['kategori']) ? $default['kategori'] : $kategori),'', "id='kategori' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('bulan',$list_bulan,set_value('bulan',isset($default['bulan']) ? $default['bulan'] : $bulan),'', "id='bulan' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex ml-2 mb-0">
                            <input type="hidden" id="eselon" value="INSPEKTORAT JENDERAL" />
                            <input type="hidden" id="satker" value="" />
							<button type="button" class="btn fs14 btn-sm btn-default cari" title="Cari"><i class="fa fa-search"></i> Cari</button>
						</div>
					</div>
					<div class="card-body fs14">
						<div class="row">
							<div class="col-sm-3">
								<button type="button" id="" class="btn btn-sm btn-default btn-block text-left bg-navy-light open-pk">Inspektorat Jenderal</button>
								<button type="button" id="SEKRETARIAT INSPEKTORAT JENDERAL" class="btn btn-sm btn-default btn-block text-left open-pk">Sekretariat Inspektorat Jenderal</button>
								<button type="button" id="INSPEKTORAT I" class="btn btn-sm btn-default btn-block text-left open-pk">Inspektorat I</button>
								<button type="button" id="INSPEKTORAT II" class="btn btn-sm btn-default btn-block text-left open-pk">Inspektorat II</button>
							</div>
							<div class="col-sm-9">
								<div id="list-content"></div>
							</div>
							<div class="col-sm-12 mt-3">
								<div class="form-group d-inline-flex mr-2 mb-0">
									<h4 class="fw800" style="font-family:system-ui;"><i class="fa fa-angle-double-right mr-2"></i>Data Ringkas</h4>
								</div>
							</div>
							<div class="col-sm-12">
								<div id="list-content-ringkas"></div>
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

	function loadListALL() {
        var bulan     = $('#bulan').val();
        var tahun     = $('#tahun').val();
        var kategori  = $('#kategori').val();
        var eselon    = $('#eselon').val();
        var satker    = $('#satker').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_pk_list',
			dataType: 'html',
			data: {
				bulan: bulan, 
				tahun: tahun, 
				kategori: kategori, 
				eselon: eselon, 
				satker: satker, 
			},
			beforeSend: function() {
				placeholderList("list-content");
			},
			success: function(dt) {
				$('#list-content').html(dt);
			}
		});
	}

	function loadListRingkas() {
        var bulan     = $('#bulan').val();
        var tahun     = $('#tahun').val();
        var kategori  = $('#kategori').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_pk_peta',
			dataType: 'html',
			data: {
				bulan: bulan, 
				tahun: tahun, 
				kategori: kategori, 
			},
			beforeSend: function() {
				placeholderList("list-content-ringkas");
			},
			success: function(dt) {
				$('#list-content-ringkas').html(dt);
			}
		});
	}

	$(document).ready(function () {
		loadListALL();
		loadListRingkas();

        $('body').on('click', '.cari', function(e) {
		    loadListALL();
			loadListRingkas();
			e.preventDefault();
		});

        $('body').on('click', '.open-pk', function(e) {
            var satker = $(this).attr('id');
            $('#satker').val(satker);
            $('.open-pk').removeClass("bg-navy-light");
            $(this).addClass("bg-navy-light");
		    loadListALL();
			e.preventDefault();
		});
	});
</script>