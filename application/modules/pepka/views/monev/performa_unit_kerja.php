
<!-- Resources -->
<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
<script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
<!-- <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script> -->
<style>
    .bg-navy-light {
        background:#445485;
        color:white;
    }
    .bg-navy-light:hover {
        background:#445485;
        color:white;
    }
    .card-navy {
        min-height: 150px;
        background: #536177;
        justify-content: center;
        color: white;
        cursor: pointer;
    }
    .card-navy:hover {
        background: #364459;
    }
	.dnone {
		display:none;
	}
	.quiz-medal {
		margin: 30px 0 0 30px;
	}
	.quiz-medal {
		position: relative;
		margin:0;
		width:fit-content;
	}

	.quiz-medal__circle {
		font-family: SANS-SERIF;
		font-size: 24px;
		font-weight: 800;
		width: 46px;
		height: 46px;
		border-radius: 100%;
		color: white;
		text-align: center;
		line-height: 38px;
		vertical-align: middle;
		position: relative;
		border-width: 0.2em;
		border-style: solid;
		z-index: 1;
		box-shadow: inset 0 0 0 #a7b2b8, 2px 2px 0 rgba(0, 0, 0, 0.08);
		border-color: #edeff1;
		text-shadow: 2px 2px 0 #98a6ad;
		background: linear-gradient(to bottom right, #d1d7da 50%, #c3cbcf 50%);
	}

	.quiz-medal__circle.quiz-medal__circle--gold {
		box-shadow: inset 0 0 0 #b67d05, 2px 2px 0 rgba(0, 0, 0, 0.08);
		border-color: #fadd40;
		text-shadow: 0 0 4px #9d6c04;
		background: linear-gradient(to bottom right, #f9ad0e 50%, #e89f06 50%);
	}

	.quiz-medal__circle.quiz-medal__circle--silver {
		box-shadow: inset 0 0 0 #a7b2b8, 2px 2px 0 rgba(0, 0, 0, 0.08);
		border-color: #edeff1;
		text-shadow: 0px 0px 4px #98a6ad;
		background: linear-gradient(to bottom right, #d1d7da 50%, #c3cbcf 50%);
	}

	.quiz-medal__circle.quiz-medal__circle--bronze {
		box-shadow: inset 0 0 0 #955405, 2px 2px 0 rgba(0, 0, 0, 0.08);
		border-color: #f7bb23;
		text-shadow: 0 0 4px #7d4604;
		background: linear-gradient(to bottom right, #df7e08 50%, #c67007 50%);
	}

	.quiz-medal__circle.quiz-medal__circle--other {
		box-shadow: inset 0 0 0 #a7b2b8, 2px 2px 0 rgba(0, 0, 0, 0.08);
		border-color: #edeff1;
		text-shadow: none;
		background: transparent;
		color: black;
	}

	.quiz-medal__ribbon {
		content: "";
		display: block;
		position: absolute;
		border-style: solid;
		border-width: 6px 10px;
		width: 0;
		height: 20px;
		top: 42px;
	}

	.quiz-medal__ribbon--left {
		border-color: #fc402d #fc402d transparent #fc402d;
		left: 4px;
		transform: rotate(20deg) translateZ(-32px);
	}

	.quiz-medal__ribbon--right {
		left: 24px;
		border-color: #f31903 #f31903 transparent #f31903;
		transform: rotate(-20deg) translateZ(-48px);
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<div class="form-group d-inline-flex mr-2 mb-0">
                            <h4 class="fw800 mb-0" style="font-family:system-ui;"><i class="fa fa-angle-double-right mr-2"></i>Prestasi Kinerja</h4>
                        </div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex ml-2 mb-0">
                            <input type="hidden" id="kategori" value="1"/>
							<button type="button" class="btn fs14 btn-sm btn-default cari" title="Cari"><i class="fa fa-search"></i> Cari</button>
						</div>
					</div>
					<div class="card-body fs14">
                        <div class="row">
			                <div class="col-sm-12">
						        <div id="list-content-ranking"></div>
					        </div>
					    </div>
					</div>
				</div>
			</div>

            <div class="col-sm-12">
				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<div class="form-group d-inline-flex mr-2 mb-0">
                            <h4 class="fw800 mb-0" style="font-family:system-ui;"><i class="fa fa-angle-double-right mr-2"></i>Target dan Capaian Perjanjian Kinerja Generik</h4>
                        </div>
						<?php
						if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) {
							?>
							<button type="button" class="btn fs14 btn-sm btn-default float-right manage-performa" title="Kelola Performa Unit Kerja"><i class="fa fa-pencil"></i> Parameter</button>
							<?php
						}
						?>
					</div>
					<div class="card-body fs14">
                        <div class="row">
			                <div class="col-sm-4">
                                <div class="card card-body card-navy text-center ffSystemUi open-content fw800" id="1">
                                    <h5>Persentase (%) Batas Tertinggi Temuan Hasil Pemeriksaan BPK</h5>
                                </div>
					        </div>
                            <div class="col-sm-4">
                                <div class="card card-body card-navy text-center ffSystemUi open-content fw800" id="2">
                                    <h5>Persentase (%) Penyelesaian Tindak Lanjut Hasil Pemeriksaan BPK Pada Tahun Berjalan</h5>
                                </div>
					        </div>
                            <div class="col-sm-4">
                                <div class="card card-body card-navy text-center ffSystemUi open-content fw800" id="3">
                                    <h5>Persentase (%) Penyelesaian Tindak Lanjut Hasil Pemeriksaan BPK Pada Tahun Sebelumnya</h5>
                                </div>
					        </div>
                            <div class="col-sm-4">
                                <div class="card card-body card-navy text-center ffSystemUi open-content fw800 mb-0" id="4">
                                    <h5>Indeks Reformasi Birokrasi berdasarkan Realisasi Rencana Aksi RB General dan RB Tematik</h5>
                                </div>
					        </div>
                            <div class="col-sm-4">
                                <div class="card card-body card-navy text-center ffSystemUi open-content fw800 mb-0" id="5">
                                    <h5>Nilai Maturitas SPIP</h5>
                                </div>
					        </div>
                            <div class="col-sm-4">
                                <div class="card card-body card-navy text-center ffSystemUi open-content fw800 mb-0" id="6">
                                    <h5>Nilai Akuntabilitas Kinerja (AKIP)</h5>
                                </div>
					        </div>
					    </div>
					</div>
				</div>
			</div>

            <div class="col-sm-12">
				<div class="card shadow-none border ffRoboto">
					<div class="card-header">
						<div class="form-group d-inline-flex mr-2 mb-0">
                            <h4 class="fw800 mb-0" style="font-family:system-ui;"><i class="fa fa-angle-double-right mr-2"></i><span id="title-content"></span></h4>
                        </div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('tipe',$list_tipe,set_value('tipe',isset($default['tipe']) ? $default['tipe'] : $tipe),'', "id='tipe' class='form-control form-control-sm tipe'")?>
						</div>
					</div>
					<div class="card-body fs14">
                        <div class="row">
			                <div class="col-sm-12">
						        <div id="list-content-target-realisasi"></div>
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

	function loadTlhpTargetRealisasi1() {
        var tahun = $('#tahun').val();
        var tipe  = $('#tipe').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/performa_target_realisasi_tlhp1',
			dataType: 'html',
			data: {
				tahun: tahun, 
				tipe: tipe, 
			},
			beforeSend: function() {
				placeholderList("list-content-target-realisasi");
			},
			success: function(dt) {
				$('#list-content-target-realisasi').html(dt);
			}
		});
	}

	function loadTlhpTargetRealisasi70() {
        var tahun = $('#tahun').val();
        var tipe  = $('#tipe').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/performa_target_realisasi_tlhp70',
			dataType: 'html',
			data: {
				tahun: tahun, 
				tipe: tipe, 
			},
			beforeSend: function() {
				placeholderList("list-content-target-realisasi");
			},
			success: function(dt) {
				$('#list-content-target-realisasi').html(dt);
			}
		});
	}

	function loadTlhpTargetRealisasi30() {
        var tahun = $('#tahun').val();
        var tipe  = $('#tipe').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/performa_target_realisasi_tlhp30',
			dataType: 'html',
			data: {
				tahun: tahun, 
				tipe: tipe, 
			},
			beforeSend: function() {
				placeholderList("list-content-target-realisasi");
			},
			success: function(dt) {
				$('#list-content-target-realisasi').html(dt);
			}
		});
	}

	function loadGenerikTargetRealisasi(kategori) {
        var tahun = $('#tahun').val();
        var tipe  = $('#tipe').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/performa_target_realisasi_generik',
			dataType: 'html',
			data: {
				tahun: tahun, 
				kategori: kategori, 
				tipe: tipe, 
			},
			beforeSend: function() {
				placeholderList("list-content-target-realisasi");
			},
			success: function(dt) {
				$('#list-content-target-realisasi').html(dt);
			}
		});
	}

	function loadRankTargetRealisasi() {
        var tahun = $('#tahun').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/performa_target_realisasi_rank',
			dataType: 'html',
			data: {
				tahun: tahun, 
			},
			beforeSend: function() {
				placeholderList("list-content-ranking");
			},
			success: function(dt) {
				$('#list-content-ranking').html(dt);
			}
		});
	}

    function filterHub() {
        var kategori = $('#kategori').val();
        if (kategori == 1) {
            // Load TLHP 1%
            $('#title-content').html('Persentase (%) Batas Tertinggi Temuan Hasil Pemeriksaan BPK');
		    loadTlhpTargetRealisasi1();
        } else if (kategori == 2) {
            // Load TLHP 70%
            $('#title-content').html('Persentase (%) Penyelesaian Tindak Lanjut Hasil Pemeriksaan BPK Pada Tahun Berjalan');
		    loadTlhpTargetRealisasi70();
        } else if (kategori == 3) {
            // Load TLHP 30%
            $('#title-content').html('Persentase (%) Penyelesaian Tindak Lanjut Hasil Pemeriksaan BPK Pada Tahun Sebelumnya');
		    loadTlhpTargetRealisasi30();
		} else if (kategori == 4) {
            // Load RB
            $('#title-content').html('Indeks Reformasi Birokrasi berdasarkan Realisasi Rencana Aksi RB General dan RB Tematik');
		    loadGenerikTargetRealisasi('RB');
        } else if (kategori == 5) {
            // Load SPIP
            $('#title-content').html('Nilai Maturitas SPIP');
		    loadGenerikTargetRealisasi('SPIP');
        } else if (kategori == 6) {
            // Load AKIP
            $('#title-content').html('Nilai Akuntabilitas Kinerja (AKIP)');
		    loadGenerikTargetRealisasi('AKIP');
        }
    }

	function ManagePerforma() {
		$.ajax({
			url: '<?php echo site_url();?>pepka/monev/performa_unit_kerja_parameter',
			dataType: 'html',
			beforeSend: function() {
				$.blockUI({ css: { 
					border: 'none', 
					backgroundColor: '#000', 
					'-webkit-border-radius': '10px', 
					'-moz-border-radius': '10px', 
					opacity: .5, 
					color: '#fff'
				} }); 
			},
			success: function (data) {
				setTimeout(function(){ 
					$.unblockUI();
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	$(document).ready(function () {
        filterHub();
		loadRankTargetRealisasi();

        $('body').on('click', '.cari', function(e) {
            filterHub();
			loadRankTargetRealisasi();
			e.preventDefault();
		});

        $('body').on('click', '.open-content', function(e) {
            var id = $(this).attr('id');
		    $('#kategori').val(id);
            filterHub();
		});

		$('body').on('click', '.manage-performa', function(e) {
            ManagePerforma();
			e.preventDefault();
		});

		$('body').on('change', '.tipe', function(e) {
            filterHub();
			e.preventDefault();
		});
	});
</script>