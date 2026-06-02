
<style>
    .bg-navy-light {
        background:#445485;
        color:white;
    }
</style>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<h4 class="fw600"><i class="fa fa-angle-double-right mr-2"></i>Pelaksanaan Anggaran</h4>
				<div class="card shadow-none border ffRoboto">
					<div class="card-body fs14">
                        <div class="row">
                            <div class="col-sm-2">
				                <h4 class="fs16 ffSystemUi fw600 p-2 bg-navy-light rounded text-center"><i class="fa fa-bank mr-2"></i>Inspektorat Jenderal</h4>
                                <div class="form-group mb-2">
                                    <?=form_dropdown('tahun_header',$list_tahun,set_value('tahun_header',$tahun),'', "id='tahun_header' class='form-control form-control-sm'")?>
                                </div>
                                <div class="form-group mb-2">
                                    <?=form_dropdown('kode_sts_history',$list_status_histori,set_value('kode_sts_history',$status_anggaran->kode_sts_history),'', "id='kode_sts_history' class='form-control form-control-sm'")?>
                                </div>
                                <div class="form-group mb-2">
                                    <button type="button" class="btn fs14 btn-sm btn-default btn-block cari-header" title="Cari"><i class="fa fa-search"></i> Cari</button>
                                </div>
                            </div>
                            <div class="col-sm-10">
                                <div id="list-content-header"></div>
                            </div>
                        </div>
					</div>
				</div>
                <div class="card shadow-none border ffRoboto">
					<div class="card-body fs14">
                        <div class="row">
                            <div class="col-sm-2">
                                <div class="form-group mb-2">
                                    <?=form_dropdown('satker_id',$list_pelaksana,set_value('satker_id',2),'', "id='satker_id' class='form-control form-control-sm'")?>
                                </div>
                                <div class="form-group mb-2">
                                    <?=form_dropdown('tahun_detail',$list_tahun,set_value('tahun_detail',$tahun),'', "id='tahun_detail' class='form-control form-control-sm'")?>
                                </div>
                                <div class="form-group mb-2">
                                    <?=form_dropdown('kode_sts_history_detail',$list_status_histori,set_value('kode_sts_history_detail',$status_anggaran->kode_sts_history),'', "id='kode_sts_history_detail' class='form-control form-control-sm'")?>
                                </div>
                                <div class="form-group mb-2">
                                    <button type="button" class="btn fs14 btn-sm btn-default btn-block cari-detail" title="Cari"><i class="fa fa-search"></i> Cari</button>
                                </div>
                            </div>
                            <div class="col-sm-10">
                                <div id="list-content-detail"></div>
                            </div>
                        </div>
					</div>
				</div>

				<h4 class="fw600"><i class="fa fa-angle-double-right mr-2"></i>Pagu Anggaran, Realisasi dan RPD Inspektorat Jenderal</h4>
				<div class="card shadow-none border ffRoboto">
					<div class="card-body fs14">
                        <div class="row">
                            <div class="col-sm-12">
								<div class="row">
									<div class="col-sm-2">
										<div class="form-group mb-2">
											<?=form_dropdown('tahun_vs',$list_tahun,set_value('tahun_vs',$tahun),'', "id='tahun_vs' class='form-control form-control-sm'")?>
										</div>
									</div>
									<div class="col-sm-2">
										<div class="form-group mb-2">
											<?=form_dropdown('bulan_vs',$list_bulan,set_value('bulan_vs',$bulan),'', "id='bulan_vs' class='form-control form-control-sm'")?>
										</div>
									</div>
									<div class="col-sm-2">
										<div class="form-group mb-2">
											<?=form_dropdown('kode_sts_history_vs',$list_status_histori,set_value('kode_sts_history_vs',$status_anggaran->kode_sts_history),'', "id='kode_sts_history_vs' class='form-control form-control-sm'")?>
										</div>
									</div>
									<div class="col-sm-2">
										<div class="form-group mb-2">
											<?=form_dropdown('status_tanggal',$list_kategori,set_value('status_tanggal','tgl_sp2d'),'', "id='status_tanggal' class='form-control form-control-sm'")?>
										</div>
									</div>
									<div class="col-sm-2">
										<div class="form-group mb-2">
											<button type="button" class="btn fs14 btn-sm btn-default btn-block cari-vs" title="Cari"><i class="fa fa-search"></i> Cari</button>
										</div>
									</div>
								</div>
                            </div>
                            <div class="col-sm-12">
                                <div id="list-content-vs"></div>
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

	function loadListHeader() {
        var tahun            = $('#tahun_header').val();
        var kode_sts_history = $('#kode_sts_history').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_anggaran_header',
			dataType: 'html',
			data: {
				tahun: tahun, 
				kode_sts_history: kode_sts_history, 
			},
			beforeSend: function() {
				placeholderList("list-content-header");
			},
			success: function(dt) {
				$('#list-content-header').html(dt);
			}
		});
	}

    function loadListDetail() {
        var tahun            = $('#tahun_detail').val();
        var kode_sts_history = $('#kode_sts_history_detail').val();
        var satker_id        = $('#satker_id').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_anggaran_detail',
			dataType: 'html',
			data: {
				tahun: tahun, 
				kode_sts_history: kode_sts_history, 
				satker_id: satker_id, 
			},
			beforeSend: function() {
				placeholderList("list-content-detail");
			},
			success: function(dt) {
				$('#list-content-detail').html(dt);
			}
		});
	}

	function loadListVs() {
        var tahun            = $('#tahun_vs').val();
        var bulan            = $('#bulan_vs').val();
        var kode_sts_history = $('#kode_sts_history_vs').val();
        var status_tanggal   = $('#status_tanggal').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_anggaran_vs',
			dataType: 'html',
			data: {
				tahun: tahun, 
				bulan: bulan, 
				kode_sts_history: kode_sts_history, 
				status_tanggal: status_tanggal, 
			},
			beforeSend: function() {
				placeholderList("list-content-vs");
			},
			success: function(dt) {
				$('#list-content-vs').html(dt);
			}
		});
	}

	$(document).ready(function () {
		loadListHeader();
		loadListDetail();
		loadListVs();

        $('body').on('click', '.cari-header', function(e) {
		    loadListHeader();
			e.preventDefault();
		});

        $('body').on('click', '.cari-detail', function(e) {
		    loadListDetail();
			e.preventDefault();
		});

		$('body').on('click', '.cari-vs', function(e) {
		    loadListVs();
			e.preventDefault();
		});

        $('#tahun_header').on('change', function() {
			var tahun = $(this).val();
			var html = '<option value="">Pilih Status History</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/pepka/manajemen/get_status_history')?>",
				dataType: "json",
				data: {tahun: tahun},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.kode_sts_history+'">'+value.kode_sts_history+' - '+value.jenis_revisi.replace(/_/g, " ")+'</option>';
					});
					$('#kode_sts_history').html(html);
				},
			});
		});

        $('#tahun_detail').on('change', function() {
			var tahun = $(this).val();
			var html = '<option value="">Pilih Status History</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/pepka/manajemen/get_status_history')?>",
				dataType: "json",
				data: {tahun: tahun},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.kode_sts_history+'">'+value.kode_sts_history+' - '+value.jenis_revisi.replace(/_/g, " ")+'</option>';
					});
					$('#kode_sts_history_detail').html(html);
				},
			});
		});

		$('#tahun_vs').on('change', function() {
			var tahun = $(this).val();
			var html = '<option value="">Pilih Status History</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/pepka/manajemen/get_status_history')?>",
				dataType: "json",
				data: {tahun: tahun},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.kode_sts_history+'">'+value.kode_sts_history+' - '+value.jenis_revisi.replace(/_/g, " ")+'</option>';
					});
					$('#kode_sts_history_vs').html(html);
				},
			});
		});
	});
</script>