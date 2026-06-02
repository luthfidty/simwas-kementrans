<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<style>
    .img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 50%;
		object-fit: cover;
	}
    .content-header .container-fluid {
		display: none;
	}
    .content-header {
		display: none;
	}
	.btn-active {
        background: #3F51B5;
        color: white;
        font-weight: 800;
        font-family: system-ui;
    }
    .btn-active:hover {
        background: #3F51B5;
        color: white;
        font-weight: 800;
        font-family: system-ui;
    }
    .star-container {
        position: relative;
        display: inline-block;
        font-size: 24px; /* Ukuran bintang */
        color: gold;
    }

    .star-container .number {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 14px; /* Ukuran angka */
        font-weight: bold;
        color: black; /* Warna angka */
    }

    .comment-container {
        position: relative;
        display: inline-block;
        font-size: 24px; /* Ukuran bintang */
        color: gray;
    }

    .comment-container .number {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 14px; /* Ukuran angka */
        font-weight: bold;
        color: white; /* Warna angka */
    }

    .rating {
        display: inline-block;
        font-size: 25px;
        font-family: Arial, sans-serif;
        position: relative;
        unicode-bidi: bidi-override;
        letter-spacing: 0px; /* Menambahkan jarak antar bintang */
    }

    .rating::before {
        content: "★★★★★"; /* Bintang kosong */
        color: #ddd;
        display: block;
    }

    .rating span {
        position: absolute;
        top: 0;
        left: 0;
        white-space: nowrap;
        overflow: hidden;
        width: 0; /* Akan diubah dengan inline CSS */
        letter-spacing: 0px; /* Jarak bintang emas harus sama */
    }

    .rating span::before {
        content: "★★★★★"; /* Bintang penuh */
        color: #ffc107;
    }

    .rating-container {
        width: 400px;
        max-width: 100%;
    }

    .rating-header {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .rating-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 5px; /* Biar ada jarak antara elemen */
        margin-bottom: 5px;
    }

    .rating-label {
        display: flex;
        align-items: center;
        gap: 5px;
        width: 30px; /* Lebar label supaya sejajar */
    }

    .rating-count {
        min-width: 30px; /* Supaya angka review tetap rata */
        text-align: right;
    }

    .rating-bar {
        flex-grow: 1;
        height: 10px;
        background: #ddd;
        border-radius: 5px;
        position: relative;
        overflow: hidden;
    }

    .rating-fill {
        height: 100%;
        background: #00e272;
        border-radius: 5px;
    }

    .ranking-container {
        max-width: 400px;
        padding: 10px;
        border-radius: 8px;
        background: #f8f8f8;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    }
    .agent {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #ddd;
    }
    .agent:last-child {
        border-bottom: none;
    }
    .agent img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-right: 10px;
        object-fit: cover;
    }
    .agent-info {
        display: flex;
        align-items: center;
        flex-grow: 1;
    }
    .agent-name {
        font-weight: bold;
    }
    .rating-container-2 {
        text-align: right;
    }
    .stars {
        color: gold;
        font-size: 16px;
    }
    .reviews {
        font-size: 12px;
        color: #555;
    }

    .rank-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }
    .rank-item:last-child {
        border-bottom: none;
    }
    .rank-item img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 10px;
    }
    .rank-info {
        display: flex;
        align-items: center;
        flex-grow: 1;
    }
    .rank-name {
        font-size: 14px;
        font-weight: bold;
    }
    .rank-count {
        font-size: 14px;
        font-weight: bold;
        color: #007BFF;
    }
</style>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-none mt-3 mb-0">
                    <div class="card-header px-0">
						<h3 class="card-title fs16 mt-2"><i class="fa fa-line-chart"></i> <?= $toolbar_title ?></h3>
                        <div class="card-tools w-50">
                            <div class="row">
                                <div class="col-sm-6">
                                    <input type="hidden" name="status_tiket" value="PROSES" id="status_tiket" />
							        <?=form_dropdown('layanan_id', $list_layanan, '1', '', "id='layanan_id' class='form-control form-control-sm'") ?>
                                </div>
                                <div class="col-sm-3">
							        <?=form_dropdown('bulan', $list_bulan, 'ALL', '', "id='bulan' class='form-control form-control-sm'") ?>
                                </div>
                                <div class="col-sm-3">
							        <?=form_dropdown('tahun', $list_tahun, date('Y'), '', "id='tahun' class='form-control form-control-sm'") ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card shadow-none mb-0">
                    <div class="card-body p-3">
                        <div id="space-status"></div>
                    </div>
                </div>

                <div class="card shadow-none border">
                    <div class="card-body p-3">
                        <div id="space-kategori"></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="row">
                    <div class="col-sm-12">
                        
                    </div>
                    <div class="col-sm-6">
                        <div class="card shadow-none border mt-3">
                            <div class="card-header">
                                <h3 class="card-title fs16"><i class="fa fa-angle-double-right"></i> Rating Layanan <span id="title-layanan">Sistem Informasi</span></h3>
                            </div>
                            <div class="card-body">
                                <div id="space-rating-layanan"></div>
                            </div>
                        </div>
                        <div class="card shadow-none border mt-3">
                            <div class="card-header">
                                <h3 class="card-title fs16">🔝 Top 5 Agen dengan Rating Tertinggi</h3>
                            </div>
                            <div class="card-body px-3 py-2">
                                <div id="space-rating-agen"></div>
                            </div>
                        </div>

                        <div class="card shadow-none border mt-3">
                            <div class="card-header">
                                <h3 class="card-title fs16">🏆 Top 5 Pelapor Terbanyak</h3>
                            </div>
                            <div class="card-body px-3 py-2">
                                <div id="space-pelapor"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card shadow-none border mt-3">
                            <div class="card-header py-2">
                                <h3 class="card-title fs16 mt-1"><i class="fa fa-angle-double-right"></i> Tiket Sedang Berjalan</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-xs fs14 btn-primary mr-1" id="btn-sedang">On Progress</button>
                                    <button type="button" class="btn btn-xs fs14 btn-default" id="btn-waiting">Waiting</button>
                                </div>
                            </div>
                            <div class="card-body px-3 py-2" style="max-height: 300px; overflow: auto;">
                                <div id="space-proses-pengerjaan"></div>
                            </div>
                        </div>
                        <div class="card shadow-none border mt-3">
                            <div class="card-body p-3">
                                <div id="space-tahun"></div>
                            </div>
                        </div>
                        <!-- Ringkasan SLA -->
                        <!-- <div class="row">
                            <div class="col-sm-4 col-12">
                                <div class="bg-white p-4 rounded-lg text-center border">
                                    <p class="text-gray-600">Rata-rata Waktu Respons</p>
                                    <p class="text-xl font-bold">1h 23m</p>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12">
                                <div class="bg-white p-4 rounded-lg text-center border">
                                    <p class="text-gray-600">Rata-rata Waktu Penyelesaian</p>
                                    <p class="text-xl font-bold">3h 45m</p>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12">
                                <div class="bg-white p-4 rounded-lg text-center border">
                                    <p class="text-gray-600">Kepatuhan SLA</p>
                                    <p class="text-xl font-bold text-green-500">92%</p>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5 mt-2">
                                        <div class="bg-green-500 h-2.5 rounded-full" style="width: 92%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- SLA per kategori -->
                        <!-- <div class="bg-white p-6 shadow rounded-xl mt-6">
                            <h3 class="text-lg font-semibold mb-4">SLA per Kategori</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span>Teknologi Informasi</span>
                                    <span class="font-semibold">88%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-blue-500 h-2.5 rounded-full" style="width: 88%;"></div>
                                </div>
                            </div>
                        </div> -->

                        <!-- Top 5 Tiket Tercepat -->
                        <!-- <div class="bg-white p-6 shadow rounded-xl mt-6">
                            <h3 class="text-lg font-semibold mb-4">5 Tiket Diselesaikan Tercepat</h3>
                            <ul class="space-y-2">
                                <li class="flex justify-between"><span>Tiket #12345</span> <span class="font-semibold">1h 05m</span></li>
                            </ul>
                        </div> -->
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

    function loadStatistikStatus() {
        var layanan_id = $("#layanan_id").val();
        var bulan      = $("#bulan").val();
        var tahun      = $("#tahun").val();
        $.ajax({
            url: "<?= site_url('pasti/dashboard/statistik_status') ?>",
            type: "POST",
            data: {
                layanan_id: layanan_id,
                bulan: bulan,
                tahun: tahun
            },
            dataType: "html",
            beforSend: function () {
                loadTablePlaceholder('space-status');
            },
            success: function (html) {
                $("#space-status").html(html);
            }
        });
    }

    function loadStatistikKategori() {
        var layanan_id = $("#layanan_id").val();
        var bulan      = $("#bulan").val();
        var tahun      = $("#tahun").val();
        $.ajax({
            url: "<?= site_url('pasti/dashboard/statistik_kategori') ?>",
            type: "POST",
            data: {
                layanan_id: layanan_id,
                bulan: bulan,
                tahun: tahun
            },
            dataType: "html",
            beforSend: function () {
                loadTablePlaceholder('space-kategori');
            },
            success: function (html) {
                $("#space-kategori").html(html);
            }
        });
    }

    function loadStatistikTahun() {
        var layanan_id = $("#layanan_id").val();
        var tahun      = $("#tahun").val();
        $.ajax({
            url: "<?= site_url('pasti/dashboard/statistik_tahun') ?>",
            type: "POST",
            data: {
                layanan_id: layanan_id,
                tahun: tahun
            },
            dataType: "html",
            beforSend: function () {
                loadTablePlaceholder('space-tahun');
            },
            success: function (html) {
                $("#space-tahun").html(html);
            }
        });
    }

    function loadStatistikRatingLayanan() {
        var layanan_id = $("#layanan_id").val();
        var bulan      = $("#bulan").val();
        var tahun      = $("#tahun").val();
        $.ajax({
            url: "<?= site_url('pasti/dashboard/statistik_rating_layanan') ?>",
            type: "POST",
            data: {
                layanan_id: layanan_id,
                bulan: bulan,
                tahun: tahun
            },
            dataType: "html",
            beforSend: function () {
                loadTablePlaceholder('space-rating-layanan');
            },
            success: function (html) {
                $("#space-rating-layanan").html(html);
            }
        });
    }

    function loadStatistikRatingAgen() {
        var layanan_id = $("#layanan_id").val();
        var bulan      = $("#bulan").val();
        var tahun      = $("#tahun").val();
        $.ajax({
            url: "<?= site_url('pasti/dashboard/statistik_rating_agen') ?>",
            type: "POST",
            data: {
                layanan_id: layanan_id,
                bulan: bulan,
                tahun: tahun
            },
            dataType: "html",
            beforSend: function () {
                loadTablePlaceholder('space-rating-agen');
            },
            success: function (html) {
                $("#space-rating-agen").html(html);
            }
        });
    }

    function loadStatistikPelapor() {
        var layanan_id = $("#layanan_id").val();
        var bulan      = $("#bulan").val();
        var tahun      = $("#tahun").val();
        $.ajax({
            url: "<?= site_url('pasti/dashboard/statistik_pelapor') ?>",
            type: "POST",
            data: {
                layanan_id: layanan_id,
                bulan: bulan,
                tahun: tahun
            },
            dataType: "html",
            beforSend: function () {
                loadTablePlaceholder('space-pelapor');
            },
            success: function (html) {
                $("#space-pelapor").html(html);
            }
        });
    }

    function loadStatistikProses() {
        var layanan_id   = $("#layanan_id").val();
        var status_tiket = $("#status_tiket").val();
        $.ajax({
            url: "<?= site_url('pasti/dashboard/statistik_proses') ?>",
            type: "POST",
            data: {
                layanan_id: layanan_id,
                status: status_tiket
            },
            dataType: "html",
            beforSend: function () {
                loadTablePlaceholder('space-proses-pengerjaan');
            },
            success: function (html) {
                $("#space-proses-pengerjaan").html(html);
            }
        });
    }

	$(document).ready(function () {
        loadStatistikStatus();
        loadStatistikKategori();
        loadStatistikTahun();
        loadStatistikRatingLayanan();
        loadStatistikRatingAgen();
        loadStatistikPelapor();
        loadStatistikProses();

        $("#layanan_id").change(function () {
            $('#title-layanan').html(' '+$(this).find('option:selected').text());

            loadStatistikStatus();
            loadStatistikKategori();
            loadStatistikTahun();
            loadStatistikRatingLayanan();
            loadStatistikRatingAgen();
            loadStatistikPelapor();
            loadStatistikProses();
        });

        $("#bulan").change(function () {
            loadStatistikStatus();
            loadStatistikKategori();
            loadStatistikTahun();
            loadStatistikRatingLayanan();
            loadStatistikRatingAgen();
            loadStatistikPelapor();
        });

        $("#tahun").change(function () {
            loadStatistikStatus();
            loadStatistikKategori();
            loadStatistikTahun();
            loadStatistikRatingLayanan();
            loadStatistikRatingAgen();
            loadStatistikPelapor();
        });

        $('#btn-sedang, #btn-waiting').on('click', function () {
            $('#btn-sedang, #btn-waiting').removeClass('btn-primary').addClass('btn-default');
            $(this).removeClass('btn-default').addClass('btn-primary');
            var status = $(this).attr('id') === 'btn-sedang' ? 'PROSES' : 'WAITING';
            $("#status_tiket").val(status);
            loadStatistikProses();
        });
    });
</script>