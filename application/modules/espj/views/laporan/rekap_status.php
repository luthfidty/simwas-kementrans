<style>
	.alert-success {
		color: #23923e;
		background: #28a7451c;
		border-color: #23923d;
	}

	.text-success {
		cursor: pointer;
	}
</style>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-2">
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter"'); ?>
				<div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<div class="card-body">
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
									<label>Satuan Kerja</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Tim Kerja</label>
									<?=form_dropdown('pelaksana_bidang_id',$list_pelaksana_bidang,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='pelaksana_bidang_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
						</div>
					</div>
					<div class="card-footer">
						<input type="hidden" name="status" id="status" value="ALL">
						<input type="hidden" name="section" id="section" value="PERJADIN">
						<button type="submit" class="btn btn-success btn-sm" name="cari" value="cari" style="width:100%;">Search</button>
					</div>
				</div>
				<?php echo form_close()?>
			</div>
			<div class="col-sm-10">
				<div class="card border shadow-none">
					<div class="card-body" style="overflow: auto;">
						<div id="content-list"></div>
					</div>
				</div>
			</div>
			<div class="col-sm-12">
				<div class="card border shadow-none">
					<div class="card-body" style="overflow: auto;">
						<div id="content-detail">
							<!-- Content detail will be loaded here -->
							 <div class="alert alert-success mb-0">
						        <i class="fa fa-info-circle"></i> Klik pada nominal untuk melihat rincian data ESPJ berdasarkan statusnya.
							 </div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<!-- Floating Back to Top Button -->
<button id="backToTopBtn" style="display:none;position:fixed;left:50%;bottom:32px;transform:translateX(-50%);z-index:9999;background:#23923e;color:#fff;border:none;border-radius:24px;padding:10px 24px;box-shadow:0 2px 8px #0002;font-size:16px;cursor:pointer;transition:background 0.2s;">
    <i class="fa fa-arrow-up"></i> Back to Top
</button>
<script type="text/javascript">
    function loadContent() {
        var tanggal_awal = $('.tanggal_awal').val();
        var tanggal_akhir = $('.tanggal_akhir').val();
        var pelaksana_id = $('#pelaksana_id').val();
        var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_content',
			dataType: 'html',
            type: 'POST',
            data: {
                tanggal_awal: tanggal_awal,
                tanggal_akhir: tanggal_akhir,
                pelaksana_id: pelaksana_id,
                pelaksana_bidang_id: pelaksana_bidang_id
            },
			beforeSend: function() {
                $('#content-list').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-list').html(data);
			},
		});
    }

	function loadBelumTerbitSpd(status) {
		var tanggal_awal 		= $('.tanggal_awal').val();
		var tanggal_akhir 		= $('.tanggal_akhir').val();
		var pelaksana_id 		= $('#pelaksana_id').val();
		var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
		$.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_belum_buat_spj_content',
			dataType: 'html',
			type: 'POST',
			data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
				status: status,
			},
			beforeSend: function() {
				$('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
				$('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
	}

	function loadBelumBuatSpj(status) {
		var tanggal_awal 		= $('.tanggal_awal').val();
		var tanggal_akhir 		= $('.tanggal_akhir').val();
		var pelaksana_id 		= $('#pelaksana_id').val();
		var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
		$.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_belum_buat_spj_content',
			dataType: 'html',
			type: 'POST',
			data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
				status: status,
			},
			beforeSend: function() {
				$('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
				$('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
	}

	function loadPerjadin(status) {
		var tanggal_awal 		= $('.tanggal_awal').val();
        var tanggal_akhir 		= $('.tanggal_akhir').val();
        var pelaksana_id 		= $('#pelaksana_id').val();
        var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_perjadin_content',
			dataType: 'html',
            type: 'POST',
            data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
                status: status,
            },
			beforeSend: function() {
                $('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
    }

	function loadPerjadinPembayaran(status, kategori) {
		var tanggal_awal 		= $('.tanggal_awal').val();
        var tanggal_akhir 		= $('.tanggal_akhir').val();
        var pelaksana_id 		= $('#pelaksana_id').val();
        var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_perjadin_pembayaran_content',
			dataType: 'html',
            type: 'POST',
            data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
                status: status,
				kategori: kategori,
            },
			beforeSend: function() {
                $('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
	}

	function loadPaketMeeting(status) {
		var tanggal_awal 		= $('.tanggal_awal').val();
        var tanggal_akhir 		= $('.tanggal_akhir').val();
        var pelaksana_id 		= $('#pelaksana_id').val();
        var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_paket_meeting_content',
			dataType: 'html',
            type: 'POST',
            data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
                status: status,
            },
			beforeSend: function() {
                $('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
    }

	function loadPaketMeetingPembayaran(status, kategori) {
		var tanggal_awal 		= $('.tanggal_awal').val();
        var tanggal_akhir 		= $('.tanggal_akhir').val();
        var pelaksana_id 		= $('#pelaksana_id').val();
        var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_paket_meeting_pembayaran_content',
			dataType: 'html',
            type: 'POST',
            data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
                status: status,
				kategori: kategori,
            },
			beforeSend: function() {
                $('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
	}

	function loadNarsum(status) {
		var tanggal_awal 		= $('.tanggal_awal').val();
        var tanggal_akhir 		= $('.tanggal_akhir').val();
        var pelaksana_id 		= $('#pelaksana_id').val();
        var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_narsum_content',
			dataType: 'html',
            type: 'POST',
            data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
                status: status,
            },
			beforeSend: function() {
                $('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
    }

	function loadNarsumPembayaran(status, kategori) {
		var tanggal_awal 		= $('.tanggal_awal').val();
		var tanggal_akhir 		= $('.tanggal_akhir').val();
		var pelaksana_id 		= $('#pelaksana_id').val();
		var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
		$.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_narsum_pembayaran_content',
			dataType: 'html',
			type: 'POST',
			data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
				status: status,
				kategori: kategori,
			},
			beforeSend: function() {
				$('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
				$('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
	}

	function loadNonPerjadin(status) {
		var tanggal_awal 		= $('.tanggal_awal').val();
        var tanggal_akhir 		= $('.tanggal_akhir').val();
        var pelaksana_id 		= $('#pelaksana_id').val();
        var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_nonperjadin_content',
			dataType: 'html',
            type: 'POST',
            data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
                status: status,
            },
			beforeSend: function() {
                $('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
    }

	function loadNonPerjadinPembayaran(status, kategori) {
		var tanggal_awal 		= $('.tanggal_awal').val();
		var tanggal_akhir 		= $('.tanggal_akhir').val();
		var pelaksana_id 		= $('#pelaksana_id').val();
		var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
		$.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_nonperjadin_pembayaran_content',
			dataType: 'html',
			type: 'POST',
			data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
				status: status,
				kategori: kategori,
			},
			beforeSend: function() {
				$('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
				$('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
	}

	function loadBelanjaPegawai(status) {
		var tanggal_awal 		= $('.tanggal_awal').val();
        var tanggal_akhir 		= $('.tanggal_akhir').val();
        var pelaksana_id 		= $('#pelaksana_id').val();
        var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_belanja_pegawai_content',
			dataType: 'html',
            type: 'POST',
            data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
                status: status,
            },
			beforeSend: function() {
                $('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
    }

	function loadBelanjaPegawaiPembayaran(status, kategori) {
		var tanggal_awal 		= $('.tanggal_awal').val();
		var tanggal_akhir 		= $('.tanggal_akhir').val();
		var pelaksana_id 		= $('#pelaksana_id').val();
		var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
		$.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_belanja_pegawai_pembayaran_content',
			dataType: 'html',
			type: 'POST',
			data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
				status: status,
				kategori: kategori,
			},
			beforeSend: function() {
				$('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
				$('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
	}

	function loadKontraktual(status) {
		var tanggal_awal 		= $('.tanggal_awal').val();
        var tanggal_akhir 		= $('.tanggal_akhir').val();
        var pelaksana_id 		= $('#pelaksana_id').val();
        var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_kontraktual_content',
			dataType: 'html',
            type: 'POST',
            data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
                status: status,
            },
			beforeSend: function() {
                $('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
    }

	function loadKontraktualPembayaran(status, kategori) {
		var tanggal_awal 		= $('.tanggal_awal').val();
		var tanggal_akhir 		= $('.tanggal_akhir').val();
		var pelaksana_id 		= $('#pelaksana_id').val();
		var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
		$.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_kontraktual_pembayaran_content',
			dataType: 'html',
			type: 'POST',
			data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
				status: status,
				kategori: kategori,
			},
			beforeSend: function() {
				$('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
				$('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
	}

	function loadSK(status) {
		var tanggal_awal 		= $('.tanggal_awal').val();
        var tanggal_akhir 		= $('.tanggal_akhir').val();
        var pelaksana_id 		= $('#pelaksana_id').val();
        var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
        $.ajax({
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_sk_content',
			dataType: 'html',
            type: 'POST',
            data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
                status: status,
            },
			beforeSend: function() {
                $('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
                $('#content-detail').html(data);
				scrollToContentDetail();
			},
		});
    }

	function loadSKPembayaran(status, kategori) {
		var tanggal_awal 		= $('.tanggal_awal').val();
		var tanggal_akhir 		= $('.tanggal_akhir').val();
		var pelaksana_id 		= $('#pelaksana_id').val();
		var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
		$.ajax({			
			url: '<?php echo site_url(); ?>espj/laporan/rekap_status_sk_pembayaran_content',
			dataType: 'html',
			type: 'POST',
			data: {
				tanggal_awal: tanggal_awal,
				tanggal_akhir: tanggal_akhir,
				pelaksana_id: pelaksana_id,
				pelaksana_bidang_id: pelaksana_bidang_id,
				status: status,
				kategori: kategori,
			},
			beforeSend: function() {
				$('#content-detail').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
			},
			success: function(data) {
				$('#content-detail').html(data);
				scrollToContentDetail();
			}
		});
	}

	function setFilterHidden(status, section) {
		$('#status').val(status);
		$('#section').val(section);
	}

	function loadContentDetail() {
		var status  = $('#status').val();
		var section = $('#section').val();
		if (section == 'PERJADIN') {
			loadPerjadin(status);
		} else if (section == 'SPP_PERJADIN') {
			loadPerjadinPembayaran(status, 'spp');
		} else if (section == 'SPM_PERJADIN') {
			loadPerjadinPembayaran(status, 'spm');
		} else if (section == 'PAKET_MEETING') {
			loadPaketMeeting(status);
		} else if (section == 'SPP_PAKET_MEETING') {
			loadPaketMeetingPembayaran(status, 'spp');
		} else if (section == 'SPM_PAKET_MEETING') {
			loadPaketMeetingPembayaran(status, 'spm');
		} else if (section == 'NARSUM') {
			loadNarsum(status);
		} else if (section == 'SPP_NARSUM') {
			loadNarsumPembayaran(status, 'spp');
		} else if (section == 'SPM_NARSUM') {
			loadNarsumPembayaran(status, 'spm');
		} else if (section == 'NONPERJADIN') {
			loadNonPerjadin(status);
		} else if (section == 'SPP_NONPERJADIN') {
			loadNonPerjadinPembayaran(status, 'spp');
		} else if (section == 'SPM_NONPERJADIN') {
			loadNonPerjadinPembayaran(status, 'spm');
		} else if (section == 'BELANJA_PEGAWAI') {
			loadBelanjaPegawai(status);
		} else if (section == 'SPP_BELANJA_PEGAWAI') {
			loadBelanjaPegawaiPembayaran(status, 'spp');
		} else if (section == 'SPM_BELANJA_PEGAWAI') {
			loadBelanjaPegawaiPembayaran(status, 'spm');
		} else if (section == 'KONTRAKTUAL') {
			loadKontraktual(status);
		} else if (section == 'SPP_KONTRAKTUAL') {
			loadKontraktualPembayaran(status, 'spp');
		} else if (section == 'SPM_KONTRAKTUAL') {
			loadKontraktualPembayaran(status, 'spm');
		} else if (section == 'SK') {
			loadSK(status);
		} else if (section == 'SPP_SK') {
			loadSKPembayaran(status, 'spp');
		} else if (section == 'SPM_SK') {
			loadSKPembayaran(status, 'spm');
		} else {
			$('#content-detail').html('<div class="alert alert-success mb-0"><i class="fa fa-info-circle"></i> Klik pada nominal untuk melihat rincian data ESPJ berdasarkan statusnya.</div>');
		}
	}

	function scrollToContentDetail() {
		$('html, body').animate({
			scrollTop: $("#content-detail").offset().top
		}, 1000);
	}

	$(document).ready(function () {
        loadContent();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.select2').select2();

        $('#form-filter').submit(function(e) {
            e.preventDefault();
            loadContent();
			loadContentDetail();
        });

		$('body').on('click', '.open-belum-terbit-spd', function(){
			var status = $(this).data('id');
			setFilterHidden(status, 'BELUM_TERBIT_SPD');
			loadBelumTerbitSpd(status);
		});

		$('body').on('click', '.open-belum-buat-spj', function(){
			var status = $(this).data('id');
			setFilterHidden(status, 'BELUM_BUAT_SPJ');
			loadBelumBuatSpj(status);
		});

		// PERJADIN
		$('body').on('click', '.open-perjadin', function(){
			var status = $(this).data('id');
			setFilterHidden(status, 'PERJADIN');
			loadPerjadin(status);
		});

		$('body').on('click', '.open-spp-perjadin', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPP_PERJADIN');
			loadPerjadinPembayaran(status, 'spp');
		});

		$('body').on('click', '.open-spm-perjadin', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPM_PERJADIN');
			loadPerjadinPembayaran(status, 'spm');
		});

		// PAKET MEETING
		$('body').on('click', '.open-paket-meeting', function(){
			var status = $(this).data('id');
			setFilterHidden(status, 'PAKET_MEETING');
			loadPaketMeeting(status);
		});

		$('body').on('click', '.open-spp-paket-meeting', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPP_PAKET_MEETING');
			loadPaketMeetingPembayaran(status, 'spp');
		});

		$('body').on('click', '.open-spm-paket-meeting', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPM_PAKET_MEETING');
			loadPaketMeetingPembayaran(status, 'spm');
		});

		// NARSUM
		$('body').on('click', '.open-narsum', function(){
			var status = $(this).data('id');
			setFilterHidden(status, 'NARSUM');
			loadNarsum(status);
		});

		$('body').on('click', '.open-spp-narsum', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPP_NARSUM');
			loadNarsumPembayaran(status, 'spp');
		});

		$('body').on('click', '.open-spm-narsum', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPM_NARSUM');
			loadNarsumPembayaran(status, 'spm');
		});

		// NON PERJADIN
		$('body').on('click', '.open-nonperjadin', function(){
			var status = $(this).data('id');
			setFilterHidden(status, 'NONPERJADIN');
			loadNonPerjadin(status);
		});

		$('body').on('click', '.open-spp-nonperjadin', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPP_NONPERJADIN');
			loadNonPerjadinPembayaran(status, 'spp');
		});

		$('body').on('click', '.open-spm-nonperjadin', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPM_NONPERJADIN');
			loadNonPerjadinPembayaran(status, 'spm');
		});

		// BELANJA PEGAWAI
		$('body').on('click', '.open-belanja-pegawai', function(){
			var status = $(this).data('id');
			setFilterHidden(status, 'BELANJA_PEGAWAI');
			loadBelanjaPegawai(status);
		});

		$('body').on('click', '.open-spp-belanja-pegawai', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPP_BELANJA_PEGAWAI');
			loadBelanjaPegawaiPembayaran(status, 'spp');
		});

		$('body').on('click', '.open-spm-belanja-pegawai', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPM_BELANJA_PEGAWAI');
			loadBelanjaPegawaiPembayaran(status, 'spm');
		});

		// KONTRAKTUAL
		$('body').on('click', '.open-kontraktual', function(){
			var status = $(this).data('id');
			setFilterHidden(status, 'KONTRAKTUAL');
			loadKontraktual(status);
		});

		$('body').on('click', '.open-spp-kontraktual', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPP_KONTRAKTUAL');
			loadKontraktualPembayaran(status, 'spp');
		});

		$('body').on('click', '.open-spm-kontraktual', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPM_KONTRAKTUAL');
			loadKontraktualPembayaran(status, 'spm');
		});

		// SK
		$('body').on('click', '.open-sk', function(){
			var status = $(this).data('id');
			setFilterHidden(status, 'SK');
			loadSK(status);
		});

		$('body').on('click', '.open-spp-sk', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPP_SK');
			loadSKPembayaran(status, 'spp');
		});

		$('body').on('click', '.open-spm-sk', function(){
			var status = 'ALL';
			setFilterHidden(status, 'SPM_SK');
			loadSKPembayaran(status, 'spm');
		});

		// Floating Back to Top logic
		$(window).on('scroll', function() {
			if ($(window).scrollTop() > 300) {
				$('#backToTopBtn').fadeIn();
			} else {
				$('#backToTopBtn').fadeOut();
			}
		});

		$('#backToTopBtn').on('click', function() {
			$('html, body').animate({scrollTop: 0}, 700);
		});
	});
</script>
