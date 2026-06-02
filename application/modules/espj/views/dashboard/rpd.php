<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card border shadow-none">
                    <div class="card-header p-3 d-flex align-items-center">
                        <h3 class="card-title fs14 mb-0 mr-3"><i class="fa fa-filter fcprimary"></i> Filter :</h3>
                        <div class="card-tools d-flex align-items-center">
                            <div class="mr-3">
                                <?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm select2 mr-2' style='min-width:130px;'")?>
                            </div>
                            <div class="mr-3">
                                <?=form_dropdown('bulan',$list_bulan,set_value('bulan',isset($default['bulan']) ? $default['bulan'] : $bulan),'', "id='bulan' class='form-control form-control-sm select2 mr-2' style='min-width:130px;'")?>
                            </div>
                            <div>
                                <?=form_dropdown('kode_sts_history',$list_anggaran_status,set_value('kode_sts_history',isset($default['kode_sts_history']) ? $default['kode_sts_history'] : $kode_sts_history),'', "id='kode_sts_history' class='form-control form-control-sm select2' style='min-width:280px;'")?>
                            </div>
                        </div>
                    </div>
					<div class="card-body">
						<div id="content-list"></div>
					</div>
				</div>
			</div>
        </div>
    </div>
</section>
<div id="activator"></div>
<script type="text/javascript">
    function loadContent() {
        var tahun = $('#tahun').val();
        var bulan = $('#bulan').val();
        var kode_sts_history = $('#kode_sts_history').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/dashboard/rpd_content',
			dataType: 'html',
            type: 'POST',
            data: {
                tahun:tahun,
                bulan:bulan,
                kode_sts_history:kode_sts_history
            },
			beforeSend: function() {
                $('#content-list').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-list').html(data);
			},
		});
    }

	$(document).ready(function () {
        loadContent();

        $('#tahun, #bulan, #kode_sts_history').change(function() {
            loadContent();
        });

        $('#tahun').change(function() {
            var tahun = $('#tahun').val();
			var html = '<option value="">Status Anggaran</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/espj/dashboard/get_anggaran_status')?>",
				dataType: "json",
				data: {tahun: tahun},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.kode_sts_history+'">'+value.kode_sts_history+' - '+value.jenis_revisi+'</option>';
					});
					$('#kode_sts_history').html(html);
				},
			});
        });
	});
</script>
