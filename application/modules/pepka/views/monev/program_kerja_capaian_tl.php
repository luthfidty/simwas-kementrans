
<style type="text/css">
	.middle-align {
		vertical-align: middle !important;
	}
    .dnone {
        display:none;
    }
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
	.card-header>.card-tools {
		margin: 0;
	}
	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #ffc107;
	}
</style>
<?php
$list_tahun = array(
	date('Y', strtotime('-20 years')) => date('Y', strtotime('-20 years')),
	date('Y', strtotime('-19 years')) => date('Y', strtotime('-19 years')),
	date('Y', strtotime('-18 years')) => date('Y', strtotime('-18 years')),
	date('Y', strtotime('-17 years')) => date('Y', strtotime('-17 years')),
	date('Y', strtotime('-16 years')) => date('Y', strtotime('-16 years')),
	date('Y', strtotime('-15 years')) => date('Y', strtotime('-15 years')),
	date('Y', strtotime('-14 years')) => date('Y', strtotime('-14 years')),
	date('Y', strtotime('-13 years')) => date('Y', strtotime('-13 years')),
	date('Y', strtotime('-12 years')) => date('Y', strtotime('-12 years')),
	date('Y', strtotime('-11 years')) => date('Y', strtotime('-11 years')),
	date('Y', strtotime('-10 years')) => date('Y', strtotime('-10 years')),
	date('Y', strtotime('-9 years')) => date('Y', strtotime('-9 years')),
	date('Y', strtotime('-8 years')) => date('Y', strtotime('-8 years')),
	date('Y', strtotime('-7 years')) => date('Y', strtotime('-7 years')),
	date('Y', strtotime('-6 years')) => date('Y', strtotime('-6 years')),
	date('Y', strtotime('-5 years')) => date('Y', strtotime('-5 years')),
	date('Y', strtotime('-4 years')) => date('Y', strtotime('-4 years')),
	date('Y', strtotime('-3 years')) => date('Y', strtotime('-3 years')),
	date('Y', strtotime('-2 years')) => date('Y', strtotime('-2 years')),
	date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?></h3>
                        <div class="card-tools">
                            <div class="form-group d-inline-flex mr-2 mb-0">
                                <?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm'")?>
                            </div>
                            <div class="form-group d-inline-flex mb-0">
                                <button type="button" class="btn fs14 btn-sm btn-default manage"><i class="fa fa-pencil"></i> Kelola Capaian Kinerja</button>
                                <button type="button" class="btn fs14 btn-sm btn-success dnone save" id="form-add-save"><i class="fa fa-check"></i> Simpan Capaian Kinerja <img class="dnone form-add-loading" src="<?php echo base_url(); ?>loading.gif"></button>
                            </div>
						</div>
					</div>
					<div class="card-body">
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

	function loadContent(action) {
        var tahun = $('#tahun').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_tl_list',
			dataType: 'html',
			data: {
				tahun: tahun, 
				action: action, 
			},
			beforeSend: function() {
				// placeholderList("list-content");
			},
			success: function(dt) {
				$('#list-content').html(dt);
			}
		});

        $('.manage').show();
        $('.save').hide();
	}

	$(document).ready(function () {
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        loadContent(null);
		$('.select2').select2();	

        $('body').on('change', '#tahun', function () {
            loadContent(null);
		});

        $('body').on('click', '.manage', function () {
            loadContent('manage');
            $('.manage').hide();
            $('.save').show();
		});

        $('.save').bind('click', function(e) {
            var form     = $('#form-add')[0];
            var data     = new FormData(form);
            var send_url = '<?php echo site_url(); ?>pepka/monev/program_kerja_capaian_tl_save';
            $.ajax({
                type: "POST",
                dataType: 'json',
                enctype: 'multipart/form-data',
                url: send_url,
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function() {
                    $('.form-add-loading').show(); 
                    $('#form-add-save').attr('disabled','disabled');
                },
                success: function (dt) {
                    Toast.fire({
                        icon: dt.status,
                        title: dt.msg
                    });

                    if (dt.status == 'success') {
                        setTimeout(function() {
                            loadContent(null);
                            $('.form-add-loading').hide(); 
                            $('#form-add-save').prop('disabled', false);
                        }, 200);
                    } else {
                        setTimeout(function(){ 
                            $('.form-add-loading').hide(); 
                            $('#form-add-save').prop('disabled', false);
                        }, 200);
                    }
                }
            });
            e.preventDefault();
        });
		
		$('.open-detail-rekomendasi-sebelum').bind('click', function(e) {
			e.preventDefault();
			var exId 			   = $(this).attr("id").split(":");
			var tahun              = exId[0];
			var val_eselon_id      = exId[1];
			var tanggal_awal       = exId[2];
			var tanggal_akhir      = exId[3];
			var status             = exId[4];
			var lhp_id       	   = exId[5];
			var eksternal_id       = exId[6];
			var where_eksternal_id = exId[7];
			var kategori           = 'sebelum';
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_eksternal/eksternal_capaian_kinerja_detail/'+btoa(kategori)+'/'+btoa(tahun)+'/'+btoa(val_eselon_id)+'/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(status)+'/'+btoa(lhp_id)+'/'+btoa(eksternal_id)+'/'+btoa(where_eksternal_id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('.sidebar_tlhp').html(data);
						$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
					}, 500);
				}
			});
		});

		$('.open-detail-rekomendasi-sesudah').bind('click', function(e) {
			e.preventDefault();
			var exId 			   = $(this).attr("id").split(":");
			var tahun              = exId[0];
			var val_eselon_id      = exId[1];
			var tanggal_awal       = exId[2];
			var tanggal_akhir      = exId[3];
			var status             = exId[4];
			var lhp_id       	   = exId[5];
			var eksternal_id       = exId[6];
			var where_eksternal_id = exId[7];
			var kategori           = 'sesudah';
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_eksternal/eksternal_capaian_kinerja_detail/'+btoa(kategori)+'/'+btoa(tahun)+'/'+btoa(val_eselon_id)+'/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(status)+'/'+btoa(lhp_id)+'/'+btoa(eksternal_id)+'/'+btoa(where_eksternal_id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('.sidebar_tlhp').html(data);
						$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
					}, 500);
				}
			});
		});

		$('.open-detail-rekomendasi-sesudah2').bind('click', function(e) {
			e.preventDefault();
			var exId 			   = $(this).attr("id").split(":");
			var tahun              = exId[0];
			var val_eselon_id      = exId[1];
			var tanggal_awal       = exId[2];
			var tanggal_akhir      = exId[3];
			var status             = exId[4];
			var lhp_id       	   = exId[5];
			var eksternal_id       = exId[6];
			var where_eksternal_id = exId[7];
			var kategori           = 'sesudah2';
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_eksternal/eksternal_capaian_kinerja_detail/'+btoa(kategori)+'/'+btoa(tahun)+'/'+btoa(val_eselon_id)+'/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(status)+'/'+btoa(lhp_id)+'/'+btoa(eksternal_id)+'/'+btoa(where_eksternal_id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('.sidebar_tlhp').html(data);
						$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
					}, 500);
				}
			});
		});
	});
</script>