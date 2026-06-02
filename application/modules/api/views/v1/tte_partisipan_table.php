<div class="card shadow-none border m-0">
    <div class="card-body">
        <h5 class="fs16 ffSystemUi fw400 mb-3 mt-3 colorPrimary text-center">
            Partisipan yang telah mengisi Daftar Hadir <?php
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
            <?php if ($selected_tanggal): ?>
                <br><span class="fs14"><?= tanggal8($selected_tanggal) ?></span><br><br>
            <?php endif; ?>
        </h5>
        <?php if (empty($result_tanggal)): ?>
            <h6 class=" colorPrimary text-center"><i class="fa fa-info-circle mr-2"> </i> Belum ada partisipan yang hadir.</h6>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-striped table-bordered fs14 ffRoboto mb-0">
                    <thead>
                        <tr>
                            <td rowspan="2" class="align-middle" align="center">No</td>
                            <td rowspan="2" class="align-middle" align="center">Nama</td>
                            <?php if ($detail->is_jam == 1): ?>
                                <td colspan="2" class="align-middle" align="center"><?= tanggal2($selected_tanggal) ?></td>
                            <?php else: ?>
                                <td rowspan="2" class="align-middle" align="center"><?= tanggal2($selected_tanggal) ?></td>
                            <?php endif; ?>
                            <td rowspan="2" class="align-middle" align="center">Tanda Tangan</td>
                        </tr>
                        <tr>
                            <?php if ($detail->is_jam == 1): ?>
                                <td align="center">Check In</td>
                                <td align="center">Check Out</td>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($result_peserta as $row) {
                            // Ambil data presensi untuk tanggal yang dipilih
                            $result_tanggal = $this->daftar_hadir_pegawai_model->get_presensi_by_name($daftar_hadir_id, $selected_tanggal, $row->nama, 'DAFTAR HADIR');

                            // Skip jika tidak ada data presensi pada tanggal yang dipilih
                            if (!$result_tanggal) {
                                continue;
                            }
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
                                    <!-- <?php if ($row->peran == 1) {
                                                echo '<span class="badge badge-primary fs14">Internal</span>';
                                            } else if ($row->peran == 3) {
                                                echo '<span class="badge badge-primary fs14">Narasumber</span>';
                                            } else {
                                                echo '<span class="badge badge-primary fs14">Eksternal</span>';
                                            } ?> -->
                                </td>
                                <?php if ($detail->is_jam == 1): ?>
                                    <!-- Untuk kategori dengan jam, tampilkan checkin dan checkout -->
                                    <td width="12%" class="align-middle" align="center">
                                        <?php
                                        if ($result_tanggal) {
                                            echo $result_tanggal->jam_checkin != '00:00:00' ? $result_tanggal->jam_checkin : '-';
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td width="12%" class="align-middle" align="center">
                                        <?php
                                        if ($result_tanggal) {
                                            echo $result_tanggal->jam_checkout != '00:00:00' ? $result_tanggal->jam_checkout : '-';
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                <?php else: ?>
                                    <!-- Jika is_jam = 0, tampilkan hanya status kehadiran -->
                                    <td width="12%" class="align-middle" align="center">
                                        <?php
                                        if ($result_tanggal) {
                                            echo '<i class="fa fa-check-circle text-success" style="font-size: 20px;"></i>';
                                        } else {
                                            echo '<i class="fa fa-times-circle text-danger" style="font-size: 20px;"></i>';
                                        }
                                        ?>
                                    </td>
                                <?php endif; ?>
                                <!-- Kolom Tanda Tangan -->
                                <td width="12%" class="align-middle" align="center">
                                    <?php if ($result_tanggal): ?>
                                        <i class="fa fa-check-circle text-success" style="font-size: 20px;"></i>
                                    <?php else: ?>
                                        <i class="fa fa-times-circle text-muted" style="font-size: 20px;"></i>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>