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

    input[type="checkbox"] {
    width: 25px; 
    height: 25px; 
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

    button.loading {
        pointer-events: none;
        opacity: 0.7;
        cursor: not-allowed;
        position: relative;
    }

    button.loading .spinner {
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-top: 3px solid white;
        border-radius: 50%;
        width: 16px;
        height: 16px;
        animation: spin 0.8s linear infinite;
        display: inline-block;
        margin-right: 8px;
        vertical-align: middle;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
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
                                        <h5 class="fs16 ffSystemUi fw200 mb-0 mt-3">DAFTAR HADIR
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
                                    <?php
                                    if ($result_peserta) {
                                    ?>
                                        <div class="col-sm-12">
                                            <div class="divider-with-dots">
                                                <span class="dot"></span>
                                                <span class="dot"></span>
                                                <span class="dot"></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="text-center">
                                                <button type="button" class="btn btn-outline-primary btn-sm px-4 fs14 ffRoboto open-partisipan">Lihat Partisipan Acara Ini</button>
                                            </div>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                    <div class="col-sm-12">
                                        <div class="divider-with-dots">
                                            <span class="dot"></span>
                                            <span class="dot"></span>
                                            <span class="dot"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 text-left fs16 px-3">
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Presensi Hari Ke <b class="fcred">*</b></label>
                                            <div class="col-sm-8 ffRoboto">
                                                <?= form_dropdown('tanggal', $list_tanggal, set_value('tanggal', isset($default['tanggal']) ? $default['tanggal'] : ''), '', "id='tanggal_form' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
                                            </div>
                                        </div>
                                        <div id="other-fields-container" class="form-fields-container">
                                            <?php if ($detail->kategori == 1 || $detail->kategori == 4 || $detail->kategori == 5): ?>
                                                <div class="form-group row mb-3">
                                                    <label class="col-sm-4">Kehadiran Sebagai <b class="fcred">*</b></label>
                                                    <div class="col-sm-8 ffRoboto">
                                                        <?= form_dropdown('peran', $list_peran, set_value('peran', ($is_input_manual == 0 && isset($data_pegawai)) ? (($data_pegawai->internal == 1) ? 1 : (($data_pegawai->internal == 0) ? 2 : 3)) : ''), '', "id='peran_form' class='form-control form-control-sm' style='width: 100%;' required") ?>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <input type="hidden" name="peran" id="peran_form" value="<?= ($is_input_manual == 0 && isset($data_pegawai)) ? (($data_pegawai->internal == 1) ? 1 : (($data_pegawai->internal == 0) ? 2 : 3)) : '' ?>">
                                            <?php endif; ?>
                                            <div class="form-group row mb-3">
                                                <label class="col-sm-4">Nama <b class="fcred">*</b></label>
                                                <div class="col-sm-8 ffRoboto">
                                                    <input type="text" name="nama" id="nama_form" class="form-control form-control-sm" value="<?= ($is_input_manual == 0 && isset($data_pegawai)) ? $data_pegawai->nama : '' ?>" placeholder="Masukan nama.." required>
                                                    <div class="text-dark mt-3" id="notif-tanda-tangan1" style="background:#027bff1c;padding: 10px;border-radius: 5px; display: none !important;">
                                                        <h5 class="fw800 ffSystemUi fs12 mb-1"><i class="fa fa-warning mr-1 text-warning"></i> Anda sebelumnya telah mengikuti kegiatan rapat lain :</h5>
                                                        <div id="isi-judul-kegiatan1"></div>
                                                        <h5 class="fw800 ffSystemUi fs12 mb-0 ml-3">Mohon pastikan agar data yang tercatat sesuai dengan kehadiran Anda.</h5>
                                                    </div>
                                                    <div class="text-dark mt-3" id="notif-tanda-tangan2" style="background:#ff02811c;padding: 10px;border-radius: 5px; display: none !important;">
                                                        <h5 class="fw800 ffSystemUi fs12 mb-1"><i class="fa fa-warning mr-1 text-danger"></i> Anda sebelumnya telah mengikuti kegiatan rapat lain :</h5>
                                                        <div id="isi-judul-kegiatan2"></div>
                                                        <h5 class="fw800 ffSystemUi fs12 mb-0 ml-3">Apakah Anda telah mengikuti rapat ini dan ingin melanjutkan pengisian kehadiran? Mohon pastikan agar data yang tercatat sesuai dengan kehadiran Anda.</h5>
                                                        <div class="text-right ffRoboto mt-2">
                                                            <button type="button" id="exit-tanda-tangan" class="btn btn-sm fs14 btn-default">Tidak</button>
                                                            <button type="button" id="next-tanda-tangan" class="btn btn-sm fs14 btn-primary">Ya</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row mb-3">
                                                <label class="col-sm-4">Jabatan <b class="fcred">*</b></label>
                                                <div class="col-sm-8 ffRoboto">
                                                    <input type="text" name="jabatan" id="jabatan_form" class="form-control form-control-sm" value="<?= ($is_input_manual == 0 && isset($data_pegawai)) ? $data_pegawai->jabatan : '' ?>" placeholder="Masukan jabatan.." required>
                                                </div>
                                            </div>
                                            <div class="form-group row mb-3">
                                                <label class="col-sm-4">Satuan Kerja/Instansi/Umum <b class="fcred">*</b></label>
                                                <div class="col-sm-8 ffRoboto">
                                                    <input type="text" name="organisasi" id="organisasi_form" class="form-control form-control-sm" value="<?= ($is_input_manual == 0 && isset($data_pegawai)) ? $data_pegawai->satuan_kerja : '' ?>" placeholder="Masukan Satuan Kerja/Instansi/Umum.." required>
                                                </div>
                                            </div>
                                            <?php if ($detail->kategori == 1 || $detail->kategori == 4 || $detail->kategori == 5): ?>
                                            <div class="form-group row mb-3">
                                            <label class="col-sm-4">Email <span class="text-gray fs14 fw200">(Optional)</span></label>
                                            <div class="col-sm-8 ffRoboto">
                                            <input type="text" name="email" id="email_form" class="form-control form-control-sm" value="" placeholder="Masukan email.." disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Nomor Telepon/HP <span class="text-gray fs14 fw200">(Optional)</span></label>
                                            <div class="col-sm-8 ffRoboto">
                                            <input type="text" name="no_telp" id="no_telp_form" class="form-control form-control-sm" value="" placeholder="08123xxxxxx" disabled>
                                            </div>
                                        </div>
                                        <?php
                                        if($detail->tanda_terima == 1){
                                        
                                        ?>
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Tanda Terima </label>
                                            <div class="col-sm-8">
                                                <div class="d-flex align-items-center">
                                                    <input class="check-box" type="checkbox" name="tanda_terima" id="tanda_terima" >
                                                    <label for="tanda_terima" class="label-checkbox mb-0 ffRoboto" style="margin-left:10px;font-weight:normal;">Anda menerima seminar kit.</label>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        }
                                        ?>
                                            <?php endif; ?>

                                            <!-- Time Display - Tampil ketika sudah checkin -->


                                            <!-- Signature Pad - Tampil berdasarkan show_signature_pad flag -->
                                            <?php if ($show_signature_pad): ?>
                                                <div id="signature-container" class="form-group row mb-3">
                                                    <label class="col-sm-4">Tanda Tangan Elektronik</label>
                                                    <div class="col-sm-8">
                                                        <div class="d-flex justify-content-between align-items-center ffRoboto" style="width: 250px;">
                                                            <button id="signature-request" class="btn btn-primary btn-sm rounded-top">Tanda Tangan Disini</button>
                                                            <a href="#" id="clear-signature" class="text-primary fs14">Hapus</a>
                                                        </div>
                                                        <canvas id="signature-pad" width="250" height="200" style="border: 2px solid #007bff; border-radius: 4px;"></canvas>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($detail->is_jam == 1): ?>
                                                <div class="divider-with-dots">
                                                    <span class="dot"></span>
                                                    <span class="dot"></span>
                                                    <span class="dot"></span>
                                                </div>
                                                <div id="time-display-container" class="form-group row mb-0">
                                                    <div class="col-sm-12">
                                                        <div class="d-flex justify-content-center align-items-center">
                                                            <div class="text-center me-4 fw200" style="font-size: 1.4rem;">
                                                                <i class="fa fa-sign-in text-primary"></i> <strong>Check-in:</strong><br>
                                                                <span id="display-jam-checkin" style="font-size: 2.5rem;" class="text-primary fw800">
                                                                    <?php
                                                                    if (isset($detail_peserta) && $detail_peserta->jam_checkin && $detail_peserta->jam_checkin != '00:00:00') {
                                                                        echo substr($detail_peserta->jam_checkin, 0, 5);
                                                                    } else {
                                                                        echo '-';
                                                                    }
                                                                    ?>
                                                                </span>
                                                            </div>
                                                            <div style="border-right: 2px solid #ddd; height: 50px; margin: 0 25px;"></div>
                                                            <div class="text-center fw200" style="font-size: 1.4rem;">
                                                                <i class="fa fa-sign-out text-danger"></i> <strong>Check-out:</strong><br>
                                                                <span id="display-jam-checkout" style="font-size: 2.5rem;" class="text-danger fw800">
                                                                    <?php
                                                                    if (isset($detail_peserta) && $detail_peserta->jam_checkout && $detail_peserta->jam_checkout != '00:00:00') {
                                                                        echo substr($detail_peserta->jam_checkout, 0, 5);
                                                                    } else {
                                                                        echo '-';
                                                                    }
                                                                    ?>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="divider-with-dots">
                                                        <span class="dot"></span>
                                                        <span class="dot"></span>
                                                        <span class="dot"></span>
                                                    </div>
                                                    <div class="text-center" id="attendance-buttons">
                                                        <?php if ($detail->is_jam == 0): ?>
                                                            <?php if ($found): ?>
                                                                <p class="text-success ffRoboto fs16 mb-1"><i class="fa fa-check-circle"></i> Anda sudah menyelesaikan presensi untuk hari ini.</p>
                                                            <?php else: ?>
                                                                <!-- Mode is_jam = 0: Tombol Simpan Daftar Kehadiran -->
                                                                <button type="submit" name="submit" value="submit" id="daftar_hadir_submit" class="btn btn-primary btn-sm rounded-pill px-4 fs14 ffRoboto"><span class="btn-teks">Simpan Daftar Kehadiran</span><i class="fa fa-check ml-2"></i></button>
                                                            <?php endif; ?>
                                                        <?php else: ?>
                                                            <!-- Mode is_jam = 1: Tombol Checkin/Checkout untuk kategori 2 & 3 -->
                                                            <!-- Buttons rendered from controller logic -->
                                                            <?php if ($show_button_checkin): ?>
                                                                <button type="submit" name="submit_checkin" value="submit_checkin" id="daftar_hadir_checkin" class="btn btn-primary btn-sm rounded-pill px-4 fs14 ffRoboto"><i class="fa fa-sign-in ml-2"></i> <span class="btn-teks">Checkin</span></button>
                                                            <?php elseif ($show_button_checkout): ?>
                                                                <button type="submit" name="submit_checkout" value="submit_checkout" id="daftar_hadir_checkout" class="btn btn-danger btn-sm rounded-pill px-4 fs14 ffRoboto">Checkout<i class="fa fa-sign-out ml-2"></i></button>
                                                            <?php elseif ($attendance_status === 'completed'): ?>
                                                                <p class="text-success"><i class="fa fa-check-circle"></i> Anda sudah menyelesaikan presensi untuk hari ini.</p>
                                                            <?php else: ?>
                                                                <!-- Default checkin button -->
                                                                <button type="submit" name="submit_checkin" value="submit_checkin" id="daftar_hadir_checkin" class="btn btn-primary btn-sm rounded-pill px-4 fs14 ffRoboto"><i class="fa fa-sign-in ml-2"></i> Checkin</button>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <small class="text-muted d-block mt-3" style="background:#027bff1c;padding: 10px;border-radius: 5px;">
                                                    <em>Tanda tangan Anda disimpan dalam bentuk yang telah di <strong>enkripsi</strong> dengan <strong style="color: #6c5ce7;">AES-256-CBC</strong>
                                                    <strong><u>Cipher</u></strong> dan <em><u>Message Authentication Code (MAC)</u></em></em>
                                                </small> -->
                                            <input type="hidden" name="daftar_hadir_id" id="daftar_hadir_id_form" value="<?= $daftar_hadir_id ?>">
                                            <input type="hidden" name="pegawai_id" id="pegawai_id_form" value="<?= ($is_input_manual == 0 && isset($data_pegawai)) ? $data_pegawai->id : 0 ?>">
                                            <input type="hidden" name="ttd" id="signature_data">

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
    // expose signaturePad and input globally so other handlers can access them
    const canvas = document.getElementById('signature-pad');
    window.signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'transparent',
        penColor: '#0b3fab'
    });

    // global reference to hidden input
    window.signatureInput = document.getElementById('signature_data');

    document.getElementById('clear-signature').addEventListener('click', function(e) {
        e.preventDefault();
        window.signaturePad.clear();
        window.signatureInput.value = '';
    });
</script>
<script type="text/javascript">
    const submitBtn = document.getElementById("daftar_hadir_submit");

    function CheckOtherPresensi() {
        var daftar_hadir_id = $('#daftar_hadir_id_form').val();
        var tanggal = $('#tanggal_form').val();
        var pegawai_id = $('#pegawai_id_form').val();
        if (pegawai_id != 0) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>api/v1/presensi_check_other',
                data: {
                    daftar_hadir_id: daftar_hadir_id,
                    pegawai_id: pegawai_id,
                    tanggal: tanggal
                },
                dataType: 'json',
                success: function(res) {
                    let isi = '<ol class="mb-0 fs12">';
                    if (res.result && Array.isArray(res.result)) {
                        res.result.forEach((item) => {
                            isi += `<li><em>${item.judul}</em></li>`;
                        });
                    }
                    isi += '</ol>';

                    $('#notif-tanda-tangan1').hide();
                    $('#notif-tanda-tangan2').hide();
                    if (submitBtn) submitBtn.disabled = false;
                    if (res.jumlah_daftar_hadir > 1) {
                        $('#isi-judul-kegiatan2').html(isi);
                        $('#notif-tanda-tangan2').show();
                        if (submitBtn) submitBtn.disabled = true;
                    } else if (res.jumlah_daftar_hadir > 0) {
                        $('#isi-judul-kegiatan1').html(isi);
                        $('#notif-tanda-tangan1').show();
                    }
                }
            });
        }
    }

    $(document).ready(function() {
        let is_input_manual = <?= $is_input_manual ?>;
        let islogin = <?= $this->auth->is_logged_in() ? 'true' : 'false' ?>;

        // Initialize select2
        $('.select2').select2();

        // Auto-show other fields container
        $('#other-fields-container').addClass('show');
        if (!is_input_manual && islogin == false) {
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                html: 'Silakan login terlebih dahulu untuk melakukan presensi.',
                confirmButtonText: 'Login',
                allowOutsideClick: false,
                allowEscapeKey: false       
            }).then((result) => {
                window.location.href = "<?= site_url('login') ?>";
            });
        }
        // For non-manual mode, set today's date
        if (!is_input_manual) {
            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = ('0' + (today.getMonth() + 1)).slice(-2);
            const dd = ('0' + today.getDate()).slice(-2);
            const todayStr = `${yyyy}-${mm}-${dd}`;
            if (todayStr === $('#tanggal_form').val()) {
                $('#tanggal_form').val(todayStr).trigger('change').trigger('select2:select');
            } else {
                $('#tanggal_form').val('').trigger('change').trigger('select2:select');
            }
            CheckOtherPresensi();
        } else {
            $("#nama_form").focus();
        }

        // Date selection validation
        $("#tanggal_form").on("change", function(e) {
            var date = $(this).val();
            if (!is_input_manual && date != '') {
                const selected = new Date(date);
                const today = new Date();

                function toYMD(d) {
                    const yyyy = d.getFullYear();
                    const mm = ('0' + (d.getMonth() + 1)).slice(-2);
                    const dd = ('0' + d.getDate()).slice(-2);
                    return `${yyyy}-${mm}-${dd}`;
                }

                if (date !== toYMD(today)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tidak Dapat Absen',
                        text: 'Absen ini hanya dapat dilakukan pada tanggal ' + selected.toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: 'long',
                            year: 'numeric'
                        }) + '.',
                    });
                    $(this).val('').change();
                    $(this).off('change');
                    setTimeout(() => {
                        $(this).on('change', arguments.callee);
                    }, 100);
                    return;
                }
            }
        });

        // Form submission
        $(document).on('submit', '#form-daftar-hadir', function(e) {
            let is_input_manual = <?= $is_input_manual ?>;
            let btn = $(e.originalEvent.submitter);
            let isCheckin = btn.attr('name') === 'submit_checkin';
            let isSubmitNormal = btn.attr('name') === 'submit';

            if (!is_input_manual) {
                let date = $('#tanggal_form').val();

                if (!date) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Tanggal Tidak Valid',
                        text: 'Silakan pilih hari presensi (harus hari ini).',
                    });
                    return;
                }

                const selected = new Date(date);
                const today = new Date();
                const toYMD = d => d.toISOString().split("T")[0];

                if (toYMD(selected) !== toYMD(today)) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Tidak Dapat Absen',
                        text: 'Anda hanya dapat absen untuk tanggal hari ini.',
                    });
                    return;
                }
            }

            // --- VALIDASI TANDA TANGAN ---
            if ((isCheckin || isSubmitNormal) && window.signaturePad) {
                if (window.signaturePad.isEmpty()) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Tanda Tangan Tidak Boleh Kosong',
                        text: 'Silakan tanda tangan terlebih dahulu.'
                    });
                    return;
                } else {
                    const dataURL = window.signaturePad.toDataURL('image/png');
                    window.signatureInput.value = dataURL;
                }
            }

            setTimeout(() => {
                btn.addClass('loading').prop('disabled', true);
                btn.html(`
                    <span class="spinner"></span> 
                    Sedang Diproses...
                `);                
            }, 0);
        });


        // Manual mode field setup
        if (is_input_manual == 0) {
            $("#peran_form").attr("readonly", true);
            $("#nama_form").attr("readonly", true);
            $("#jabatan_form").attr("readonly", true);
            $("#organisasi_form").attr("readonly", true);
            $("#email_form").attr("disabled", false);
            $("#no_telp_form").attr("disabled", false);
        } else {
            $("#pegawai_id_form").val(0);
            $("#peran_form").attr("readonly", true);
            $("#nama_form").attr("readonly", true);
            $("#jabatan_form").attr("readonly", true);
            $("#organisasi_form").attr("readonly", true);
            $("#email_form").attr("disabled", true);
            $("#no_telp_form").attr("disabled", true);

            $("#peran_form").on("change", function(e) {
                $("#nama_form").focus();
            });

            $("#tanggal_form").on("change", function(e) {
                var date = $(this).val();
                if (is_input_manual == 1 && date != '') {
                    $("#peran_form").attr("readonly", false);
                    $("#nama_form").attr("readonly", false);
                    $("#jabatan_form").attr("readonly", false);
                    $("#organisasi_form").attr("readonly", false);
                    $("#email_form").attr("disabled", false);
                    $("#no_telp_form").attr("disabled", false);
                } else {
                    $("#peran_form").attr("readonly", true);
                    $("#nama_form").attr("readonly", true);
                    $("#jabatan_form").attr("readonly", true);
                    $("#organisasi_form").attr("readonly", true);
                    $("#email_form").attr("disabled", true);
                    $("#no_telp_form").attr("disabled", true);
                }
            });

            // Debounce timer untuk keyup
            let checkManualTimeout;

            // Autocomplete for manual mode
            $("#nama_form").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "<?php echo site_url('/api/v1/get_data_pegawai_st') ?>",
                        dataType: "json",
                        data: {
                            term: request.term,
                            internal_id: '<?= $detail->internal_id ?>',
                            daftar_hadir_id: '<?= $daftar_hadir_id ?>'
                        },
                        success: function(result) {
                            response(result);
                        }
                    });
                },
                minLength: 3,
                select: function(event, ui) {
                    var pegawai_id = ui.item.pegawai_id;
                    if (pegawai_id == null) {
                        pegawai_id = 0;
                    }
                    var nama = ui.item.value;
                    var jabatan = ui.item.jabatan;
                    var instansi = ui.item.instansi;

                    $("#pegawai_id_form").val(pegawai_id);
                    $("#nama_form").val(nama);
                    $("#jabatan_form").val(jabatan);
                    $("#organisasi_form").val(instansi);
                    CheckOtherPresensi();
                    CheckManualDataInput(); // Fetch langsung saat pilih autocomplete
                    $("#email_form").focus();
                }
            });

            // Cek data manual saat keyup dari nama field dengan debounce
            $("#nama_form").on("keyup", function() {
                clearTimeout(checkManualTimeout);
                checkManualTimeout = setTimeout(function() {
                    CheckManualDataInput();
                }, 500); // Tunggu 500ms setelah user berhenti mengetik
            });
        }

        // ✅ FUNGSI BARU: Cek data manual input
        function CheckManualDataInput() {
            let is_input_manual = <?= $is_input_manual ?>;
            let is_jam = <?= $detail->is_jam ?>;
            let kategori = <?= $detail->kategori ?>;

            if (is_input_manual == 1) { // Hanya untuk manual mode
                var daftar_hadir_id = $('#daftar_hadir_id_form').val();
                var tanggal = $('#tanggal_form').val();
                var nama = $('#nama_form').val();

                if (tanggal && nama) {
                    // Cek data manual input dengan nama
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo site_url(); ?>api/v1/presensi_check_manual_data',
                        data: {
                            daftar_hadir_id: daftar_hadir_id,
                            tanggal: tanggal,
                            nama: nama
                        },
                        dataType: 'json',
                        success: function(res) {
                            if (res.found) {
                                // Data sudah ada, sembunyikan signature pad, tampilkan waktu
                                $('#signature-container').hide();

                                $('#attendance-buttons').html('<p class="text-success"><i class="fa fa-check-circle"></i> Anda sudah menyelesaikan presensi untuk tanggal ini.</p>');

                                Swal.fire({
                                    icon: 'info',
                                    title: 'Data Sudah Ada',
                                    text: 'Anda telah melakukan presensi untuk tanggal ini.',
                                });
                            } else {
                                // Data belum ada, tampilkan signature pad dan tombol presensi
                                $('#signature-container').show();
                                $('#time-display-container').hide();

                                // Tampilkan kembali tombol presensi
                                $('#attendance-buttons').html(`
                                    <button type="submit" name="submit" value="submit" id="daftar_hadir_submit" class="btn btn-primary btn-sm rounded-pill px-4 fs14 ffRoboto">
                                        Simpan Daftar Kehadiran<i class="fa fa-check ml-2"></i>
                                    </button>
                                `);
                            }
                        }
                    });
                }
            }
        }

        // Modal button actions
        $('#exit-tanda-tangan').on('click', function() {
            var href = '<?php echo site_url(); ?>api/v1/daftar_hadir/<?= base64_encode($daftar_hadir_id) ?>';
            window.location.href = href;
        });

        $('#next-tanda-tangan').on('click', function() {
            $('#notif-tanda-tangan2').hide();
            if (submitBtn) submitBtn.disabled = false;
        });

        // Partisipan modal
        $(".open-partisipan").click(function() {
            var daftar_hadir_id = '<?= $daftar_hadir_id ?>';
            $.ajax({
                url: '<?php echo site_url(); ?>api/v1/presensi_partisipan/' + btoa(daftar_hadir_id),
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
                        $('#activator').html(data);
                    }, 500);
                }
            });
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