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

    input.uppercase {
        text-transform: uppercase;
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
                                        <?php
                                        if ($detail_peserta) {
                                        ?>
                                            <h5 class="fs18 ffSystemUi fw400 mb-0 mt-3">Terima Kasih</h5>
                                            <h5 class="fs16 ffSystemUi fw200 mb-3 text-gray">Kepada Yth.</h5>
                                            <h5 class="fs18 ffSystemUi fw800 mb-2"><?= $detail_peserta->nama ?></h5>
                                            <h5 class="fs16 ffSystemUi mb-2">--- ---</h5>
                                            <h5 class="fs16 ffSystemUi fw200 mb-3 text-gray">atas partisipasi dan konfirmasi kehadirannya dalam Acara</h5>
                                        <?php
                                        }
                                        ?>
                                        <h5 class="fs16 ffSystemUi colorPrimary fw600 mb-3 mt-3">"<?= $detail->judul ?>"</h5>
                                        <h5 class="fs16 ffSystemUi text-orange fw600 mb-1"><i class="fa fa-map-marker mr-1"></i><?= $detail->lokasi_detail ?></h5>
                                        <h5 class="fs16 ffSystemUi text-orange fw400 mb-0"><i class="fa fa-calendar mr-1"></i><?= tanggal6($detail->tanggal_awal, $detail->tanggal_akhir) ?></h5>
                                        <h5 class="fs16 ffSystemUi fw400 mb-0 mt-3">Partisipan yang telah mengisi Daftar Hadir <?php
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
                                                                                                                                ?></h5>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="divider-with-dots">
                                            <span class="dot"></span>
                                            <span class="dot"></span>
                                            <span class="dot"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped table-bordered fs14 ffRoboto mb-0">
                                                <thead>
                                                    <tr>
                                                        <td rowspan="2" class="align-middle" align="center">No</td>
                                                        <td rowspan="2" class="align-middle" align="center">Nama</td>
                                                        <?php foreach ($waktu as $row): ?>
                                                            <?php if ($detail->is_jam == 1): ?>
                                                                <td colspan="2" class="align-middle" align="center"><?= tanggal2($row->tanggal) ?></td>
                                                            <?php else: ?>
                                                                <td rowspan="2" class="align-middle" align="center"><?= tanggal2($row->tanggal) ?></td>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                    <tr>
                                                        <?php if ($detail->is_jam == 1): ?>
                                                            <?php foreach ($waktu as $row): ?>
                                                                <td align="center">Check In</td>
                                                                <td align="center">Check Out</td>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $no = 1;
                                                    foreach ($result_peserta as $row) {
                                                    ?>
                                                        <tr>
                                                            <td align="center" width="1%"><?= $no++ ?></td>
                                                            <td align="left">
                                                                <span class="ffSystemUi fw400"><?= $row->nama ?></span><br>
                                                                <?php if ($row->jabatan != '') {
                                                                    echo $row->jabatan;
                                                                } else {
                                                                    echo '-';
                                                                } ?><br>
                                                                <?php if ($row->organisasi != '') {
                                                                    echo $row->organisasi;
                                                                } else {
                                                                    echo '-';
                                                                } ?><br>
                                                                <?php if ($row->peran == 1) {
                                                                    echo '<span class="badge badge-primary fs14">Internal</span>';
                                                                } else if ($row->peran == 3) {
                                                                    echo '<span class="badge badge-primary fs14">Narasumber</span>';
                                                                } else {
                                                                    echo '<span class="badge badge-primary fs14">Eksternal</span>';
                                                                } ?>
                                                            </td>
                                                            <?php
                                                            foreach ($waktu as $row_waktu) {
                                                                $result_tanggal = $this->daftar_hadir_pegawai_model->get_presensi_by_name($daftar_hadir_id, $row_waktu->tanggal, $row->nama, 'DAFTAR HADIR');
                                                                if ($detail->is_jam == 1) {
                                                                    // Untuk kategori lain, tampilkan checkin dan checkout
                                                            ?>
                                                                    <td width="10%" class="align-middle">
                                                                        <?php
                                                                        if ($result_tanggal) {
                                                                            echo $result_tanggal->jam_checkin != '00:00:00' ? $result_tanggal->jam_checkin : '-';
                                                                        } else {
                                                                            echo '-';
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                    <td width="10%" class="align-middle">
                                                                        <?php
                                                                        if ($result_tanggal) {
                                                                            echo $result_tanggal->jam_checkout != '00:00:00' ? $result_tanggal->jam_checkout : '-';
                                                                        } else {
                                                                            echo '-';
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                <?php
                                                                } else {
                                                                    // Jika is_jam = 0, tampilkan hanya status kehadiran
                                                                ?>
                                                                    <td width="10%" class="align-middle">
                                                                        <?php
                                                                        if ($result_tanggal) {
                                                                            echo '<i class="fa fa-check-circle text-success" style="font-size: 20px;"></i>';
                                                                        } else {
                                                                            echo '<i class="fa fa-times-circle text-danger" style="font-size: 20px;"></i>';
                                                                        }
                                                                        ?>
                                                                    </td>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                        </tr>
                                                    <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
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
<script type="text/javascript">
    $(document).ready(function() {});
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