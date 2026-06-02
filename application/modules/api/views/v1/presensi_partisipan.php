<div class="modal fade" id="modal-partisipan">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?= $toolbar_title ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body ffRoboto fs14 p-2">
                <div class="card shadow-none border m-0">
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
                                <h5 class="fs16 ffSystemUi fw400 mb-0 mt-3">Partisipan yang telah mengisi Daftar Hadir</h5>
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
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $("#modal-partisipan").modal({
            show: true
        });
    });
</script>