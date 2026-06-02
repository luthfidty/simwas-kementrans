<style>
    body {
        background-image: none !important;
    }

    .card {
        box-shadow: 0 4px 24px 0 rgba(34, 41, 47, 0.1);
        border-radius: 0.5rem
    }

    .otp-container,
    .email-otp-container {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }

    .otp-input,
    .email-otp-input {
        width: 40px;
        height: 40px;
        text-align: center;
        font-size: 18px;
        margin: 0 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
        outline: none;
        transition: border-color 0.3s;
    }

    .otp-input:focus,
    .email-otp-input:focus {
        border-color: #007bff;
    }

    .email-otp {
        margin-top: 25px;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        .brand-image {
            width: 30%;
            margin-bottom: 10px;
        }

        .card {
            margin: 10px 10px;
        }
    }

    @media (min-width: 768px) and (max-width: 1024px) {
        .brand-image {
            width: 12%;
            margin-bottom: 10px;
        }

        .card {
            margin: 10px 10px;
        }
    }

    @media (min-width: 1024px) {
        .brand-image {
            width: 12%;
            margin-bottom: 10px;
        }

        .card {
            margin: 70px 10px;
        }
    }

    .brand-icon {
        width: 35px;
    }

    .colorPrimary {
        color: #118eea;
    }

    .colorSecondary {
        color: #6889a6;
    }

    .btn-danger {
        color: #fff;
        background-color: #ff5c6c !important;
        border-color: #ff5c6c !important;
    }

    .btn-success {
        background-color: #63d252 !important;
        border-color: #63d252 !important;
        background-image: none;
    }

    .bg-green-light {
        background: #e2fee2 !important;
    }

    .bg-red-light {
        background: #ffe7e9 !important;
    }

    .via {
        cursor: pointer;
        text-align: left !important;
    }

    .via:hover {
        background: #f8f9fa !important;
    }

    .dnone {
        display: none;
    }

    .cpointer {
        cursor: pointer;
    }

    .divider-with-dots {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 20px 0;
        position: relative;
    }

    .divider-with-dots::before,
    .divider-with-dots::after {
        content: '';
        flex: 1;
        height: 1px;
        background-color: #e0e0f0;
        margin: 0 10px;
    }

    .dot {
        width: 6px;
        height: 6px;
        background-color: #118eea;
        border-radius: 50%;
        margin: 0 2px;
    }

    .ffSystemUi {
        font-family: system-ui;
    }

    div:where(.swal2-container) div:where(.swal2-html-container) {
        padding-top: 0px !important;
    }

    .swal2-content {
        padding: 0.5rem 1rem 0;
        font-family: 'Roboto';
        font-size: 16px;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 50px;
    }

    .slider:before {
        content: "";
        position: absolute;
        height: 16px;
        width: 16px;
        border-radius: 50px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: 0.4s;
    }

    input:checked+.slider {
        background-color: #4CAF50;
    }

    input:checked+.slider:before {
        transform: translateX(26px);
    }

    .slider.round {
        border-radius: 50px;
    }

    .slider.round:before {
        border-radius: 50%;
    }

    .form-fields-container {
        display: none;
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
    }

    .form-fields-container.show {
        display: block;
        opacity: 1;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<body class="hold-transition sidebar-mini layout-navbar-fixed" style="background-image:url('<?= base_url() ?>uploads/image/simwas_konfirmasi.png') !important;background-size: cover;">
    <div class="wrapper">
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-3 col-md-0 col-lg-3">
                    </div>
                    <div class="col-sm-6 col-md-12 col-lg-6">
                        <?= form_open($this->uri->uri_string(), 'id="form-daftar-hadir" class="form-horizontal form-validation" '); ?>
                        <div class="card shadow-none border">
                            <div class="card-body text-center">
                                <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image mt-3">
                                <br>
                                <div class="row">
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-4">
                                        <h3 class="fw800 ffSystemUi mb-0 colorPrimary">SIMWAS</h3>
                                    </div>
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-12">
                                        <h5 class="fs16 ffSystemUi fw200 mb-0 mt-3">TANDA TANGAN ELEKTRONIK
                                            <?php
                                            $kategori_label = '';
                                            switch ($detail->kategori) {
                                                case 1:
                                                    $kategori_label = 'PENUGASAN';
                                                    break;
                                                case 2:
                                                    $kategori_label = 'PENGAWASAN';
                                                    break;
                                                case 3:
                                                    $kategori_label = 'LEMBUR';
                                                    break;
                                                case 4:
                                                    $kategori_label = 'RDK';
                                                    break;
                                            }
                                            echo $kategori_label ? '- ' . $kategori_label : '';
                                            ?>
                                        </h5>
                                        <h5 class="fs16 ffSystemUi fw200 mb-3"><?= strtoupper(strtolower($detail->pelaksana)) ?></h5>
                                        <h5 class="fs16 ffSystemUi colorPrimary fw600 mb-3 mt-3">"<?= $detail->judul ?>"</h5>
                                        <h5 class="fs16 ffSystemUi text-orange fw600 mb-1"><i class="fa fa-map-marker mr-1"></i><?= $detail->lokasi_detail ?></h5>
                                        <h5 class="fs16 ffSystemUi text-orange fw400 mb-3"><i class="fa fa-calendar mr-1"></i><?= tanggal6($detail->tanggal_awal, $detail->tanggal_akhir) ?></h5>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="divider-with-dots">
                                            <span class="dot"></span>
                                            <span class="dot"></span>
                                            <span class="dot"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 text-left fs16 px-3">
                                        <?php if ($tglparams != ''): ?>
                                            <!-- Select Tanggal Kegiatan (Disabled untuk tanggal spesifik) -->
                                            <div class="form-group row mb-3">
                                                <label class="col-sm-4">Tanggal Kegiatan</label>
                                                <div class="col-sm-8">
                                                    <select id="select-tanggal-kegiatan-specific" class="form-control form-control-sm" disabled>
                                                        <?php
                                                        $no_hari = 1;
                                                        foreach ($waktu as $row):
                                                            $selected = ($row->tanggal == $tglparams) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?= base64_encode($row->tanggal) ?>" <?= $selected ?>>
                                                                <?= tanggal8($row->tanggal) ?> (Hari Ke-<?= $no_hari ?>)
                                                            </option>
                                                        <?php
                                                            $no_hari++;
                                                        endforeach;
                                                        ?>
                                                    </select>
                                                    <input type="hidden" name="tanggal" value="<?= $tglparams ?>">
                                                </div>
                                            </div>

                                            <!-- Container untuk Tabel Partisipan (akan dimuat via AJAX) -->
                                            <div id="table-partisipan-specific-container" class="form-group row mb-3">
                                                <div class="col-sm-12">
                                                    <div id="table-partisipan-specific-content">
                                                        <!-- Tabel akan dimuat di sini via AJAX -->
                                                    </div>
                                                </div>
                                            </div>
                                        <?php elseif (!$existing_tte['found']): ?>
                                            <div class="alert alert-danger">
                                                <p class="mb-0">Tidak ada akses tanda tangan elektronik pada daftar hadir ini.</p>
                                            </div>
                                        <?php else: ?>
                                            <!-- Mode update semua tanggal - tidak ada form lihat tanggal -->
                                            <input type="hidden" name="tanggal" value="">

                                            <h6 class="alert alert-info rounded text-center mb-4 fw600 fs16"> <i class="fa fa-info-circle mt-2 mb-2"> </i> TTE akan diterapkan ke semua tanggal dalam kegiatan ini.</h6>


                                            <!-- Select Tanggal Kegiatan -->
                                            <div class="form-group row mb-3">
                                                <label class="col-sm-4">Tanggal Kegiatan</label>
                                                <div class="col-sm-8">
                                                    <select id="select-tanggal-kegiatan" class="form-control form-control-sm">
                                                        <option value="">--- Lihat Tanggal ---</option>
                                                        <?php
                                                        $no_hari = 1;
                                                        foreach ($waktu as $row):
                                                            $selected = ($no_hari == 1) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?= base64_encode($row->tanggal) ?>" <?= $selected ?>>
                                                                <?= tanggal8($row->tanggal) ?> (Hari Ke-<?= $no_hari ?>)
                                                            </option>
                                                        <?php
                                                            $no_hari++;
                                                        endforeach;
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Container untuk Tabel Partisipan -->
                                            <div id="table-partisipan-container" class="form-group row mb-3" style="display:none;">
                                                <div class="col-sm-12">
                                                    <div id="table-partisipan-content">
                                                        <!-- Tabel akan dimuat di sini via AJAX -->
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <div id="other-fields-container" class="form-fields-container show">
                                            <!-- Signature Pad -->
                                            <?php if ($existing_tte && $existing_tte['found']): ?>
                                                <div id="signature-container" class="form-group row mb-3 mt-5">
                                                    <div class="col-sm-12">
                                                        <div class="row">
                                                            <!-- TTD 1 (Kiri) -->
                                                            <div class="col-sm-6 text-center mb-5" id="ttd-1-container">
                                                                <!-- Nama (di atas) -->
                                                                <p class="ffSystemUi fw600 mb-2 fs14"><?= $ttd1_nama ?></p>

                                                                <?php if ($ttd1_signed): ?>
                                                                    <!-- Tampilkan icon ceklis jika sudah ditandatangani -->
                                                                    <div style="width: 250px; height: 150px; margin: 0 auto; border: 2px solid #28a745; border-radius: 4px; display: flex; flex-direction: column; align-items: center; justify-content: center; background-color: #d4edda;">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" style="width: 80px; height: 80px; fill: #28a745;"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                                                                            <path d="M192 192C192 174.3 206.3 160 224 160C241.7 160 256 174.3 256 192L256 199.8C256 227.5 253.6 255.1 248.9 282.3L164.5 307.6C123.9 319.8 96.1 357.2 96.1 399.6L96.1 432L24.1 432C10.8 432 .1 442.7 .1 456C.1 469.3 10.8 480 24.1 480L96.6 480C100.8 516 131.4 544 168.6 544C194.6 544 218.6 530.1 231.5 507.5L245.4 483.2C272.2 436.2 291.9 385.5 303.8 332.7L398.2 304.4L385.7 341.9C382.4 351.7 384.1 362.4 390.1 370.7C396.1 379 405.7 384 416 384L544 384C561.7 384 576 369.7 576 352C576 334.3 561.7 320 544 320L460.4 320L478.4 266.1C482.2 254.8 479.3 242.3 471 233.7C462.7 225.1 450.3 221.9 438.8 225.3L316.4 262.1C318.8 241.4 320 220.7 320 199.8L320 192C320 139 277 96 224 96C171 96 128 139 128 192L128 224C128 241.7 142.3 256 160 256C177.7 256 192 241.7 192 224L192 192zM182.8 369L231.8 354.3C221.4 388.1 207.3 420.7 189.7 451.5L175.8 475.8C174.3 478.4 171.5 480.1 168.4 480.1C163.7 480.1 159.9 476.3 159.9 471.6L159.9 399.7C159.9 385.6 169.2 373.1 182.7 369zM616 480C629.3 480 640 469.3 640 456C640 442.7 629.3 432 616 432L323.1 432C316.6 448.3 309.4 464.3 301.5 480L616 480z" />
                                                                        </svg>
                                                                        <p class="mb-0 text-center ffSystemUi">
                                                                            <small class="fw600" style="background-color: #28a745; color: white; padding: 4px 10px; border-radius: 4px; display: inline-block;">
                                                                                Sudah Ditandatangani&nbsp; <i class="fa fa-lock"></i>
                                                                            </small>
                                                                        </p>
                                                                    </div>

                                                                <?php else: ?>
                                                                    <div class="d-flex justify-content-between align-items-center ffRoboto " style="width: 250px; margin: 0 auto;">
                                                                        <button type="button" id="signature-request-1" class="btn btn-primary btn-sm rounded-top" <?= !$ttd1_enabled ? 'hidden' : '' ?>>
                                                                            Tanda Tangan Disini
                                                                        </button>
                                                                        <a href="#" id="clear-signature-1" class="text-primary fs14" <?= !$ttd1_enabled ? 'hidden' : '' ?>>Hapus</a>
                                                                    </div>
                                                                    <canvas id="signature-pad-1" width="250" height="150" style="border: 2px solid <?= $ttd1_enabled ? '#007bff' : '#ccc' ?>; border-radius: 4px; margin: 0 auto; display: block; <?= !$ttd1_enabled ? 'opacity: 0; pointer-events: none;' : '' ?>"></canvas>
                                                                <?php endif; ?>

                                                                <!-- Jabatan (di bawah) -->
                                                                <?php if ($ttd_status_data && !empty($ttd_status_data->ttd_jabatan)): ?>
                                                                    <p class="ffSystemUi fw600 mb-0 mt-2 fs13"><?= $ttd_status_data->ttd_jabatan ?></p>
                                                                <?php endif; ?>
                                                            </div>

                                                            <!-- TTD 2 (Kanan) -->
                                                            <div class="col-sm-6 text-center " id="ttd-2-container">
                                                                <!-- Nama (di atas) -->
                                                                <p class="ffSystemUi fw600 mb-2 fs13"><?= $ttd2_nama ?></p>

                                                                <?php if ($ttd2_signed): ?>
                                                                    <!-- Tampilkan icon ceklis jika sudah ditandatangani -->
                                                                    <div style="width: 250px; height: 150px; margin: 0 auto; border: 2px solid #28a745; border-radius: 4px; display: flex; flex-direction: column; align-items: center; justify-content: center; background-color: #d4edda;">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" style="width: 80px; height: 80px; fill: #28a745;"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                                                                            <path d="M192 192C192 174.3 206.3 160 224 160C241.7 160 256 174.3 256 192L256 199.8C256 227.5 253.6 255.1 248.9 282.3L164.5 307.6C123.9 319.8 96.1 357.2 96.1 399.6L96.1 432L24.1 432C10.8 432 .1 442.7 .1 456C.1 469.3 10.8 480 24.1 480L96.6 480C100.8 516 131.4 544 168.6 544C194.6 544 218.6 530.1 231.5 507.5L245.4 483.2C272.2 436.2 291.9 385.5 303.8 332.7L398.2 304.4L385.7 341.9C382.4 351.7 384.1 362.4 390.1 370.7C396.1 379 405.7 384 416 384L544 384C561.7 384 576 369.7 576 352C576 334.3 561.7 320 544 320L460.4 320L478.4 266.1C482.2 254.8 479.3 242.3 471 233.7C462.7 225.1 450.3 221.9 438.8 225.3L316.4 262.1C318.8 241.4 320 220.7 320 199.8L320 192C320 139 277 96 224 96C171 96 128 139 128 192L128 224C128 241.7 142.3 256 160 256C177.7 256 192 241.7 192 224L192 192zM182.8 369L231.8 354.3C221.4 388.1 207.3 420.7 189.7 451.5L175.8 475.8C174.3 478.4 171.5 480.1 168.4 480.1C163.7 480.1 159.9 476.3 159.9 471.6L159.9 399.7C159.9 385.6 169.2 373.1 182.7 369zM616 480C629.3 480 640 469.3 640 456C640 442.7 629.3 432 616 432L323.1 432C316.6 448.3 309.4 464.3 301.5 480L616 480z" />
                                                                        </svg>
                                                                        <p class="mb-0 text-center ffSystemUi">
                                                                            <small class="fw600" style="background-color: #28a745; color: white; padding: 4px 10px; border-radius: 4px; display: inline-block;">
                                                                                Sudah Ditandatangani&nbsp; <i class="fa fa-lock"></i>
                                                                            </small>
                                                                        </p>
                                                                    </div>

                                                                <?php else: ?>
                                                                    <div class="d-flex justify-content-between align-items-center ffRoboto" style="width: 250px; margin: 0 auto;">
                                                                        <button type="button" id="signature-request-2" class="btn btn-primary btn-sm rounded-top" <?= !$ttd2_enabled ? 'hidden' : '' ?>>
                                                                            Tanda Tangan Disini
                                                                        </button>
                                                                        <a href="#" id="clear-signature-2" class="text-primary fs14" <?= !$ttd2_enabled ? 'hidden' : '' ?>>Hapus</a>
                                                                    </div>
                                                                    <canvas id="signature-pad-2" width="250" height="150" style="border: 2px solid <?= $ttd2_enabled ? '#007bff' : '#ccc' ?>; border-radius: 4px; margin: 0 auto; display: block; <?= !$ttd2_enabled ? 'opacity: 0; pointer-events: none;' : '' ?>"></canvas>
                                                                <?php endif; ?>

                                                                <!-- Jabatan (di bawah) -->
                                                                <?php if ($ttd_status_data && !empty($ttd_status_data->ttd2_jabatan)): ?>
                                                                    <p class="ffSystemUi fw600 mb-2 fs13 mb-0 mt-2"><?= $ttd_status_data->ttd2_jabatan ?></p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="divider-with-dots">
                                                    <span class="dot"></span>
                                                    <span class="dot"></span>
                                                    <span class="dot"></span>
                                                </div>
                                                <div class="text-center" id="attendance-buttons">
                                                    <!-- Submit button akan ditampilkan secara dinamis oleh checkAndUpdateSignaturePad -->
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <small class="text-muted d-block mt-3" style="background:#027bff1c;padding: 10px;border-radius: 5px;">
                                                    <em>Tanda tangan Anda disimpan dalam bentuk yang telah di <strong>enkripsi</strong> dengan <strong style="color: #6c5ce7;">AES-256-CBC</strong>
                                                    <strong><u>Cipher</u></strong> dan <em><u>Message Authentication Code (MAC)</u></em></em>
                                                </small> -->

                                        <input type="hidden" name="daftar_hadir_id" id="daftar_hadir_id_form" value="<?= $daftar_hadir_id ?>">
                                        <input type="hidden" name="ttd_type" value="<?= $ttd_type ?>">
                                        <input type="hidden" name="ttd1" id="signature_data_1">
                                        <input type="hidden" name="ttd2" id="signature_data_2">

                                    </div>
                                </div>
                                <?= form_close() ?>
                            </div>
                            <div class="col-sm-3 col-md-0 col-lg-3">
                            </div>
                        </div>
                    </div>
        </section>
    </div>
</body>
<div id="activator"></div>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.5/dist/signature_pad.umd.min.js"></script>
<script>
    // Initialize signature pads only if canvas exists and is not disabled
    const canvas1 = document.getElementById('signature-pad-1');
    const canvas2 = document.getElementById('signature-pad-2');

    if (canvas1 && canvas1.style.pointerEvents !== 'none') {
        window.signaturePad1 = new SignaturePad(canvas1, {
            backgroundColor: 'transparent',
            penColor: '#0b3fab'
        });
        window.signatureInput1 = document.getElementById('signature_data_1');

        const clearBtn1 = document.getElementById('clear-signature-1');
        if (clearBtn1) {
            clearBtn1.addEventListener('click', function(e) {
                e.preventDefault();
                if (window.signaturePad1) {
                    window.signaturePad1.clear();
                    window.signatureInput1.value = '';
                }
            });
        }
    }

    if (canvas2 && canvas2.style.pointerEvents !== 'none') {
        window.signaturePad2 = new SignaturePad(canvas2, {
            backgroundColor: 'transparent',
            penColor: '#0b3fab'
        });
        window.signatureInput2 = document.getElementById('signature_data_2');

        const clearBtn2 = document.getElementById('clear-signature-2');
        if (clearBtn2) {
            clearBtn2.addEventListener('click', function(e) {
                e.preventDefault();
                if (window.signaturePad2) {
                    window.signaturePad2.clear();
                    window.signatureInput2.value = '';
                }
            });
        }
    }
</script>
<script type="text/javascript">
    const submitBtn = document.getElementById("daftar_hadir_submit");

    // Fungsi untuk menampilkan submit button
    function showSubmitButton(ttd_type) {
        var buttonHTML = `<button type="submit" name="submit_tte" value="submit_tte" id="daftar_hadir_submit" class="btn btn-primary btn-sm rounded-pill px-4 fs14 ffRoboto">Tanda Tangan Sekarang<i class="fa fa-edit ml-2"></i></button>`;
        $('#attendance-buttons').html(buttonHTML);
    }

    // Fungsi untuk menyembunyikan submit button
    function hideSubmitButton() {
        $('#attendance-buttons').html('');
    }

    // Fungsi untuk cek dan update signature pad - GLOBAL
    function checkAndUpdateSignaturePad(daftar_hadir_id, tanggal, ttd_type) {

        $.ajax({
            url: '<?= base_url() ?>api/v1/check_tte_status_by_date',
            type: 'GET',
            dataType: 'json',
            data: {
                daftar_hadir_id: daftar_hadir_id,
                tanggal: tanggal,
                ttd_type: ttd_type
            },
            success: function(response) {

                if (response.found) {
                    // Update TTD 1 berdasarkan status
                    if (ttd_type === 'ttd1') {
                        if (response.ttd1_signed) {
                            updateSignaturePadToSigned('ttd1', response.ttd1_nama, response.ttd1_jabatan);
                        } else {
                            updateSignaturePadToUnsigned('ttd1', response.ttd1_nama, response.ttd1_jabatan);
                        }
                        if (response.ttd2_signed) {
                            updateSignaturePadToSigned('ttd2', response.ttd2_nama, response.ttd2_jabatan);
                        } else {
                            updateSignaturePadToHidden('ttd2', response.ttd2_nama, response.ttd2_jabatan);
                        }
                        // Show submit button hanya jika ttd1 belum ditandatangani
                        if (!response.ttd1_signed) {
                            showSubmitButton(ttd_type);
                        } else {
                            hideSubmitButton();
                        }
                    }
                    if (ttd_type === 'ttd2') {
                        if (response.ttd1_signed) {
                            updateSignaturePadToSigned('ttd1', response.ttd1_nama, response.ttd1_jabatan);
                        } else {
                            updateSignaturePadToHidden('ttd1', response.ttd1_nama, response.ttd1_jabatan);
                        }
                        if (response.ttd2_signed) {
                            updateSignaturePadToSigned('ttd2', response.ttd2_nama, response.ttd2_jabatan);
                        } else {
                            updateSignaturePadToUnsigned('ttd2', response.ttd2_nama, response.ttd2_jabatan);
                        }
                        // Show submit button hanya jika ttd2 belum ditandatangani
                        if (!response.ttd2_signed) {
                            showSubmitButton(ttd_type);
                        } else {
                            hideSubmitButton();
                        }
                    }
                } else {}
            },
            error: function(xhr, status, error) {}
        });
    }

    // Fungsi untuk mengupdate signature pad ke status "Sudah Ditandatangani"
    function updateSignaturePadToSigned(ttd_num, nama, jabatan) {
        var containerId = ttd_num === 'ttd1' ? '#ttd-1-container' : '#ttd-2-container';
        var signatureContainer = $(containerId);

        // Ganti canvas dengan icon checkmark
        var signedHTML = `
            <div style="width: 250px; height: 150px; margin: 0 auto; border: 2px solid #28a745; border-radius: 4px; display: flex; flex-direction: column; align-items: center; justify-content: center; background-color: #d4edda;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" style="width: 80px; height: 80px; fill: #28a745;"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path d="M192 192C192 174.3 206.3 160 224 160C241.7 160 256 174.3 256 192L256 199.8C256 227.5 253.6 255.1 248.9 282.3L164.5 307.6C123.9 319.8 96.1 357.2 96.1 399.6L96.1 432L24.1 432C10.8 432 .1 442.7 .1 456C.1 469.3 10.8 480 24.1 480L96.6 480C100.8 516 131.4 544 168.6 544C194.6 544 218.6 530.1 231.5 507.5L245.4 483.2C272.2 436.2 291.9 385.5 303.8 332.7L398.2 304.4L385.7 341.9C382.4 351.7 384.1 362.4 390.1 370.7C396.1 379 405.7 384 416 384L544 384C561.7 384 576 369.7 576 352C576 334.3 561.7 320 544 320L460.4 320L478.4 266.1C482.2 254.8 479.3 242.3 471 233.7C462.7 225.1 450.3 221.9 438.8 225.3L316.4 262.1C318.8 241.4 320 220.7 320 199.8L320 192C320 139 277 96 224 96C171 96 128 139 128 192L128 224C128 241.7 142.3 256 160 256C177.7 256 192 241.7 192 224L192 192zM182.8 369L231.8 354.3C221.4 388.1 207.3 420.7 189.7 451.5L175.8 475.8C174.3 478.4 171.5 480.1 168.4 480.1C163.7 480.1 159.9 476.3 159.9 471.6L159.9 399.7C159.9 385.6 169.2 373.1 182.7 369zM616 480C629.3 480 640 469.3 640 456C640 442.7 629.3 432 616 432L323.1 432C316.6 448.3 309.4 464.3 301.5 480L616 480z" />
                </svg>
                <p class="mb-0 text-center ffSystemUi">
                    <small class="fw600" style="background-color: #28a745; color: white; padding: 4px 10px; border-radius: 4px; display: inline-block;">
                        Sudah Ditandatangani&nbsp; <i class="fa fa-lock"></i>
                    </small>
                </p>
            </div>
        `;

        // Hapus canvas, button clear, dan button request
        var colNum = ttd_num === 'ttd1' ? '1' : '2';
        signatureContainer.find(`#signature-pad-${colNum}`).remove();
        signatureContainer.find(`#clear-signature-${colNum}`).remove();
        signatureContainer.find(`#signature-request-${colNum}`).remove();
        signatureContainer.find('.d-flex').remove();

        // Hapus SVG dan badge jika sudah ada
        signatureContainer.find('svg').closest('div').remove();

        // Update nama
        signatureContainer.find('p').first().text(nama);

        // Insert signed HTML setelah nama
        signatureContainer.find('p').first().after(signedHTML);

        // Update jabatan jika ada
        var jabatanPs = signatureContainer.find('p');
        if (jabatanPs.length > 1) {
            jabatanPs.last().text(jabatan);
        }

        // Destroy signature pad jika ada
        if (ttd_num === 'ttd1' && window.signaturePad1) {
            window.signaturePad1 = null;
        } else if (ttd_num === 'ttd2' && window.signaturePad2) {
            window.signaturePad2 = null;
        }

    }

    // Fungsi untuk mengupdate signature pad ke status "Hidden/Disabled"
    function updateSignaturePadToHidden(ttd_num, nama, jabatan) {
        var colNum = ttd_num === 'ttd1' ? '1' : '2';
        var containerId = ttd_num === 'ttd1' ? '#ttd-1-container' : '#ttd-2-container';
        var signatureContainer = $(containerId);

        // Buat canvas dengan style hidden/disabled
        var hiddenCanvasHTML = `
            <div class="d-flex justify-content-between align-items-center ffRoboto" style="width: 250px; margin: 0 auto;">
                <button type="button" id="signature-request-${colNum}" class="btn btn-primary btn-sm rounded-top" hidden>
                    Tanda Tangan Disini
                </button>
                <a href="#" id="clear-signature-${colNum}" class="text-primary fs14" hidden>Hapus</a>
            </div>
            <canvas id="signature-pad-${colNum}" width="250" height="150" style="border: 2px solid #ccc; border-radius: 4px; margin: 0 auto; display: block; opacity: 0; pointer-events: none;"></canvas>
        `;

        // Hapus signed display jika ada
        signatureContainer.find('svg').closest('div').remove();

        // Remove old canvas dan button jika ada
        signatureContainer.find(`#signature-pad-${colNum}`).remove();
        signatureContainer.find(`#clear-signature-${colNum}`).remove();
        signatureContainer.find(`#signature-request-${colNum}`).remove();
        signatureContainer.find('.d-flex').remove();

        // Update nama
        var namaP = signatureContainer.find('p').first();
        namaP.text(nama);

        // Insert hidden canvas setelah nama
        namaP.after(hiddenCanvasHTML);

        // Update jabatan (paragraph paling akhir)
        var allPs = signatureContainer.find('p');
        if (allPs.length > 1) {
            allPs.last().text(jabatan || '');
        }

        // Destroy signature pad jika ada
        if (ttd_num === 'ttd1' && window.signaturePad1) {
            window.signaturePad1 = null;
        } else if (ttd_num === 'ttd2' && window.signaturePad2) {
            window.signaturePad2 = null;
        }
    }

    // Fungsi untuk mengupdate signature pad ke status "Belum Ditandatangani"
    function updateSignaturePadToUnsigned(ttd_num, nama, jabatan) {
        var colNum = ttd_num === 'ttd1' ? '1' : '2';
        var containerId = ttd_num === 'ttd1' ? '#ttd-1-container' : '#ttd-2-container';
        var signatureContainer = $(containerId);


        // Buat canvas baru
        var canvasHTML = `
            <div class="d-flex justify-content-between align-items-center ffRoboto" style="width: 250px; margin: 0 auto;">
                <button type="button" id="signature-request-${colNum}" class="btn btn-primary btn-sm rounded-top">
                    Tanda Tangan Disini
                </button>
                <a href="#" id="clear-signature-${colNum}" class="text-primary fs14">Hapus</a>
            </div>
            <canvas id="signature-pad-${colNum}" width="250" height="150" style="border: 2px solid #007bff; border-radius: 4px; margin: 0 auto; display: block;"></canvas>
        `;

        // Hapus signed display jika ada
        signatureContainer.find('svg').closest('div').remove();

        // Remove old canvas dan button jika ada
        signatureContainer.find(`#signature-pad-${colNum}`).remove();
        signatureContainer.find(`#clear-signature-${colNum}`).remove();
        signatureContainer.find(`#signature-request-${colNum}`).remove();
        signatureContainer.find('.d-flex').remove();

        // Update nama
        var namaP = signatureContainer.find('p').first();
        namaP.text(nama);

        // Insert canvas setelah nama
        namaP.after(canvasHTML);

        // Update jabatan (paragraph paling akhir)
        var allPs = signatureContainer.find('p');
        if (allPs.length > 1) {
            allPs.last().text(jabatan || '');
        }

        // Initialize signature pad baru
        setTimeout(function() {
            var canvas = document.getElementById(`signature-pad-${colNum}`);
            if (canvas) {
                if (ttd_num === 'ttd1') {
                    window.signaturePad1 = new SignaturePad(canvas, {
                        backgroundColor: 'transparent',
                        penColor: '#0b3fab'
                    });
                    window.signatureInput1 = document.getElementById('signature_data_1');

                    var clearBtn1 = document.getElementById('clear-signature-1');
                    if (clearBtn1) {
                        clearBtn1.addEventListener('click', function(e) {
                            e.preventDefault();
                            if (window.signaturePad1) {
                                window.signaturePad1.clear();
                                window.signatureInput1.value = '';
                            }
                        });
                    }
                } else {
                    window.signaturePad2 = new SignaturePad(canvas, {
                        backgroundColor: 'transparent',
                        penColor: '#0b3fab'
                    });
                    window.signatureInput2 = document.getElementById('signature_data_2');

                    var clearBtn2 = document.getElementById('clear-signature-2');
                    if (clearBtn2) {
                        clearBtn2.addEventListener('click', function(e) {
                            e.preventDefault();
                            if (window.signaturePad2) {
                                window.signaturePad2.clear();
                                window.signatureInput2.value = '';
                            }
                        });
                    }
                }
            }
        }, 100);
    }

    $(document).ready(function() {
        // Initialize select2
        $('.select2').select2();

        // Form fields always visible - no need for toggle logic
        $('#other-fields-container').addClass('show');

        // Focus nama field if not readonly
        if (!$("#nama_form").prop('readonly')) {
            $("#nama_form").focus();
        }

        // Handle select tanggal kegiatan change
        $(document).on('change', '#select-tanggal-kegiatan', function(e) {
            e.preventDefault();
            var tanggal = $(this).val();

            if (tanggal == '') {
                // Jika pilih "--- Pilih Tanggal ---", sembunyikan tabel
                $('#table-partisipan-container').hide();
                $('#table-partisipan-content').html('');
                return;
            }

            var daftar_hadir_id = '<?= base64_encode($daftar_hadir_id) ?>';
            var ttd_type = '<?= $ttd_type ?>';
            var url = '<?= base_url() ?>api/v1/tte_partisipan_table/' + daftar_hadir_id + '/' + tanggal;

            // Load table content via AJAX
            $.ajax({
                url: url,
                type: 'GET',
                beforeSend: function() {
                    $('#table-partisipan-content').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Memuat data...</div>');
                    $('#table-partisipan-container').show();
                },
                success: function(response) {

                    if (response && response.trim() !== '') {
                        $('#table-partisipan-content').html(response);
                    } else {
                        $('#table-partisipan-content').html('<div class="alert alert-warning">Tidak ada data partisipan.</div>');
                    }

                    // Setelah tabel dimuat, cek status TTD untuk tanggal tersebut
                    checkAndUpdateSignaturePad(daftar_hadir_id, tanggal, ttd_type);
                },
                error: function(xhr, status, error) {
                    $('#table-partisipan-content').html('<div class="alert alert-danger">Gagal memuat data partisipan. ' + error + '</div>');
                }
            });
        });

        if ($('#select-tanggal-kegiatan').length > 0) {
            $('#select-tanggal-kegiatan').trigger('change');
        }

        // Jika di mode spesifik tanggal, juga trigger check signature pad
        if ($('#select-tanggal-kegiatan-specific').length > 0) {
            var selectedDate = $('#select-tanggal-kegiatan-specific').val();
            var daftarHadirId = '<?= base64_encode($daftar_hadir_id) ?>';
            var ttd_type = '<?= $ttd_type ?>';
            if (selectedDate) {
                setTimeout(function() {
                    checkAndUpdateSignaturePad(daftarHadirId, selectedDate, ttd_type);
                }, 500);
            }
        }

        $(document).on('submit', '#form-daftar-hadir', function(e) {
            var submitterName = '';
            if (e.originalEvent && e.originalEvent.submitter) {
                submitterName = $(e.originalEvent.submitter).attr('name') || '';
            }
            var isSubmitTTE = submitterName === 'submit_tte' || $('[name="submit_tte"]').length > 0 && $(document.activeElement).attr('name') === 'submit_tte';

            if (isSubmitTTE) {
                e.preventDefault();

                var hasError = false;
                var errorMessage = '';

                if (window.signaturePad1) {
                    if (window.signaturePad1.isEmpty()) {
                        hasError = true;
                        errorMessage = 'Tanda Tangan 1 tidak boleh kosong. Silakan tanda tangan terlebih dahulu.';
                    } else {
                        const dataURL1 = window.signaturePad1.toDataURL('image/png');
                        if (window.signatureInput1) window.signatureInput1.value = dataURL1;
                    }
                }
                if (window.signaturePad2 && !hasError) {
                    if (window.signaturePad2.isEmpty()) {
                        hasError = true;
                        errorMessage = 'Tanda Tangan 2 tidak boleh kosong. Silakan tanda tangan terlebih dahulu.';
                    } else {
                        const dataURL2 = window.signaturePad2.toDataURL('image/png');
                        if (window.signatureInput2) window.signatureInput2.value = dataURL2;
                    }
                }

                if (hasError) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tanda Tangan Tidak Boleh Kosong',
                        text: errorMessage
                    });
                    return false;
                }

                var form = this;
                var action = $(form).attr('action') || window.location.href;
                var fd = new FormData(form);
                fd.set('submit_tte', 'submit_tte');

                var $btn = $('#daftar_hadir_submit');
                $btn.prop('disabled', true).addClass('disabled');

                $.ajax({
                    url: action,
                    type: 'POST',
                    data: fd,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response && response.success) {
                            if (window.signaturePad1) {
                                window.signaturePad1.clear();
                                if (window.signatureInput1) window.signatureInput1.value = '';
                            }
                            if (window.signaturePad2) {
                                window.signaturePad2.clear();
                                if (window.signatureInput2) window.signatureInput2.value = '';
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                html: response.message || 'Tanda tangan berhasil disimpan.',
                                showConfirmButton: true,
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            }).then(function() {
                                var selectedTanggal = '';
                                if ($('#select-tanggal-kegiatan').length) selectedTanggal = $('#select-tanggal-kegiatan').val();
                                if ($('#select-tanggal-kegiatan-specific').length) selectedTanggal = $('#select-tanggal-kegiatan-specific').val();

                                var encodedDaftarId = '<?= base64_encode($daftar_hadir_id) ?>';
                                var currentTtdType = '<?= $ttd_type ?>';

                                setTimeout(function() {
                                    checkAndUpdateSignaturePad(encodedDaftarId, selectedTanggal, currentTtdType);
                                }, 700);
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: (response && response.message) ? response.message : 'Gagal menyimpan tanda tangan'
                            });
                        }
                    },
                    error: function(xhr, status, err) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Terjadi kesalahan saat menyimpan tanda tangan'
                        });
                    },
                    complete: function() {
                        $btn.prop('disabled', false).removeClass('disabled');
                    }
                });
            }
        });
    });
</script>
<?php if ($this->session->flashdata('swal')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '<?= $this->session->flashdata("swal")["title"]; ?>',
                text: '<?= $this->session->flashdata("swal")["text"]; ?>',
                icon: '<?= $this->session->flashdata("swal")["icon"]; ?>',
                confirmButtonText: 'OK'
            });
        });
    </script>
<?php endif; ?>

<?php if ($tglparams != ''): ?>
    <script>
        $(document).ready(function() {
            // Load tabel partisipan saat halaman dimuat
            const selectedDate = '<?= base64_encode($tglparams) ?>';
            const daftarHadirId = '<?= base64_encode($daftar_hadir_id) ?>';
            const ttd_type = '<?= $ttd_type ?>';

            if (selectedDate) {
                // Show loading indicator
                $('#table-partisipan-specific-content').html('<div class="text-center py-4"><i class="fa fa-spinner fa-spin"></i> Memuat data partisipan...</div>');
                $('#table-partisipan-specific-container').show();

                // Load table via AJAX
                $.ajax({
                    url: '<?= base_url() ?>api/v1/tte_partisipan_table/' + daftarHadirId + '/' + selectedDate,
                    type: 'GET',
                    success: function(response) {
                        $('#table-partisipan-specific-content').html(response);

                        // Setelah tabel dimuat, cek status TTD untuk tanggal tersebut
                        checkAndUpdateSignaturePad(daftarHadirId, selectedDate, ttd_type);
                    },
                    error: function() {
                        $('#table-partisipan-specific-content').html('<div class="alert alert-danger">Gagal memuat data partisipan.</div>');
                    }
                });
            }
        });
    </script>
<?php endif; ?>