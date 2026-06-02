<?php
if ($waktu_pelaksanaan) {
    echo '<div class="p-2">';
    ?>
    <div class="row mb-2">
        <div class="col-sm-8 ffRoboto">
            <?=form_dropdown('tanggal_presensi',$list_tanggal,set_value('tanggal_presensi',isset($default['tanggal_presensi']) ? $default['tanggal_presensi'] : $daftar_hadir_waktu_id),'', "id='tanggal_presensi_form' class='form-control form-control-sm w-auto'")?>
        </div>
       <div class="col-sm-4 ffRoboto">
            <div class="row">
                <div class="col-6">
                    <button type="button" class="btn btn-sm btn-default btn-block cetak-output-daftar-hadir" id="<?=$daftar_hadir_waktu_id?>"><i class="fa fa-print mr-2"></i>Cetak</button>
                </div>
                <div class="col-6">
                    <button type="button" class="btn btn-sm btn-default btn-block cetak-output-pdf" title="Cetak daftar hadir tanpa jam"><i class="fa fa-file-pdf mr-2"></i>Cetak</button>
                </div>
            </div>
        </div>
    </div>
    <?php
    echo '</div>';
}
?>

<table align="center" width="100%" class="lha">
    <tr>
        <td style="display: initial;">
            <table align="center" width="100%">
                <tr>
                    <td align="center" class="pt-2">
                        <img src="<?php echo base_url(); ?>uploads/kop_surat/<?php if ($detail) { echo $detail->kop; } else { echo $header->kop_st; } ?>" style="width: 90%;">
                    </td>
                </tr>
            </table>
            <table align="center" width="90%">
                <tr>
                    <td width="5%">&nbsp;</td>
                    <td colspan="6" align="center">
                        <h5 class="ffSystemUi mt-3" style="font-weight:900;">
                            <?php 
                            if ($detail && isset($detail->kategori) && $detail->kategori == 3) {
                                echo 'Daftar Hadir Lembur';
                            } else {
                                echo 'Daftar Hadir';
                            }
                            ?>
                        </h5>
                        <h5 class="ffSystemUi mb-3" style="font-weight:900;">"<?php if ($detail) { echo $detail->judul; } else { echo $header->judul; } ?>"</h5>
                    </td>
                    <td width="5%">&nbsp;</td>
                </tr>
                <tr>
                    <td width="5%">&nbsp;</td>
                    <td valign="top" width="18%">Hari/Tanggal</td>
                    <td align="center" valign="top" width="3%">:</td>
                    <td colspan="4"><?php if ($waktu) { echo tanggal8($waktu->tanggal); } else { echo tanggal8($header->start_date); } ?></td>
                    <td width="5%">&nbsp;</td>
                </tr>
                <?php if (!isset($hide_jam) || !$hide_jam): ?>
                <tr class="row-jam-print">
                    <td width="5%">&nbsp;</td>
                    <td valign="top" width="18%">Jam</td>
                    <td align="center" valign="top" width="3%">:</td>
                    <td colspan="4"><?php if ($waktu) { echo date('H:i', strtotime($waktu->jam_awal)).' s.d. '.date('H:i', strtotime($waktu->jam_akhir)); } else { echo date('H:i', strtotime($header->start_time)).' s.d. '.date('H:i', strtotime($header->end_time)); } ?></td>
                    <td width="5%">&nbsp;</td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td width="5%">&nbsp;</td>
                    <td valign="top" width="18%">Tempat</td>
                    <td align="center" valign="top" width="3%">:</td>
                    <td colspan="4"><?php if ($detail) { echo $detail->lokasi_detail; } else { echo '-'; } ?></td>
                    <td width="5%">&nbsp;</td>
                </tr>
            </table>
            <br>
            <table class="table table-bordered fs14" align="center" style="width:85%;">
                <tr style="font-weight:900;" class="ffSystemUi">
                    <td width="3%" align="center" class="align-middle">NO</td>
                    <td align="center" class="align-middle">NAMA</td>
                    <td width="15%" align="center" class="align-middle">JABATAN</td>
                    <td width="15%" align="center" class="align-middle">SATUAN KERJA</td>
                    <?php if ($detail && isset($detail->kategori) && ($detail->kategori == 2 || $detail->kategori == 3)) { ?>
                    <td width="10%" align="center" class="align-middle">JAM TIBA</td>
                    <td width="10%" align="center" class="align-middle">JAM PULANG</td>
                    <?php if ($detail->kategori == 3) { 
                        $kategori_nama = '';
                        if ($detail->kategori == 1) { $kategori_nama = 'Penugasan'; }
                        else if ($detail->kategori == 2) { $kategori_nama = 'Pengawasan'; }
                        else if ($detail->kategori == 3) { $kategori_nama = 'Lembur'; }
                        else if ($detail->kategori == 4) { $kategori_nama = 'RDK'; }
                    ?>
                    <td width="10%" align="center" class="align-middle">DURASI <?=strtoupper($kategori_nama)?></td>
                    <?php } ?>
                    <?php } ?>
                    <td width="15%" align="center" class="align-middle">TANDA TANGAN</td>
                </tr>
                <?php
                if ($result_peserta) {
                    $no = 1;
                    foreach ($result_peserta as $row) {
                        ?>
                        <tr>
                            <td align="center"><?=$no++?></td>
                            <td><?=$row->nama?></td>
                            <td><?php if ($row->jabatan != '') { echo $row->jabatan; } else { echo '-'; } ?></td>
                            <td><?php if ($row->organisasi != '') { echo $row->organisasi; } else { echo '-'; } ?></td>
                        <?php if ($detail && isset($detail->kategori) && ($detail->kategori == 2 || $detail->kategori == 3)) { ?>
                            <td align="center"><?php if (isset($row->jam_masuk) && $row->jam_masuk != '' && date('H:i', strtotime($row->jam_masuk)) != '00:00') { echo date('H:i', strtotime($row->jam_masuk)); } else { echo '-'; } ?></td>
                            <td align="center"><?php if (isset($row->jam_keluar) && $row->jam_keluar != '' && date('H:i', strtotime($row->jam_keluar)) != '00:00') { echo date('H:i', strtotime($row->jam_keluar)); } else { echo '-'; } ?></td>
                            <?php if ($detail->kategori == 3) { ?>
                            <td align="center">
                                <?php
                                if (isset($row->jam_masuk) && isset($row->jam_keluar) && $row->jam_masuk != '' && $row->jam_keluar != '' && date('H:i', strtotime($row->jam_masuk)) != '00:00' && date('H:i', strtotime($row->jam_keluar)) != '00:00') {
                                    $jam_masuk = trim($row->jam_masuk);
                                    $jam_keluar = trim($row->jam_keluar);
                                    $time_masuk = strtotime($jam_masuk);
                                    $time_keluar = strtotime($jam_keluar);
                                    $total_detik = abs($time_keluar - $time_masuk);
                                    
                                    $jam = intdiv($total_detik, 3600);
                                    $sisa_detik = $total_detik % 3600;
                                    $menit = intdiv($sisa_detik, 60);
                                    $detik = $sisa_detik % 60;
                                    echo sprintf('%02d:%02d:%02d', $jam, $menit, $detik);
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <?php } ?>
                        <?php } ?>
                            <td align="center">
                                <img src="<?=$row->ttd?>" style="width: 80px;">
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    $no = 1;
                    for ($i=0; $i < 15; $i++) { 
                        ?>
                        <tr>
                            <td align="center"><?php echo $no++; ?></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <?php if ($detail && isset($detail->kategori) && ($detail->kategori == 2 || $detail->kategori == 3)) { ?>
                            <td></td>
                            <td></td>
                            <?php if ($detail->kategori == 3) { ?>
                            <td></td>
                            <?php } ?>
                            <?php } ?>
                            <td></td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </table>
            <?php if ($detail && isset($detail->kategori) && ($detail->kategori == 2)) { ?>
            <table align="right" width="50%" style="margin-top: 30px;">
                <tr>
                    <td align="center" style="padding-top: 20px;">
                        <?php 
                            $kota = !empty($kabkota_nama) ? $kabkota_nama : 'Jakarta';
                            echo $kota . ', ' . (($waktu) ? date('d F Y', strtotime($waktu->tanggal)) : date('d F Y', strtotime($header->start_date)));
                        ?>
                    </td>
                </tr>
                <tr>
                    <td align="center">
                        Mengetahui,
                    </td>
                </tr>
            </table>
            <?php } ?>
            <table align="center" width="100%" style="margin-top: 30px;">
                <tr>
                    <?php if ($detail && isset($detail->kategori) && ($detail->kategori == 2)) { ?>
                    <td width="50%" valign="top">
                        <table width="100%" border="0">
                            <tr>
                                <td align="center">
                                    <strong><?php if ($waktu && isset($waktu->ttd_jabatan) && $waktu->ttd_jabatan != '') { echo $waktu->ttd_jabatan; } ?></strong>
                                </td>
                            </tr>
                            <tr>
                                <td height="80px" align="center">
                                    <?php
                                    $ttd1_src = '';
                                    if ($waktu) {
                                        $candidate = '';
                                        if (!empty($waktu->ttd_image)) {
                                            $candidate = $waktu->ttd_image;
                                        } elseif (!empty($waktu->ttd_img)) {
                                            $candidate = $waktu->ttd_img;
                                        }

                                        if (!empty($candidate)) {
                                            if (strpos($candidate, 'data:') === 0 || preg_match('/^https?:\/\//i', $candidate)) {
                                                $ttd1_src = $candidate;
                                            } else {
                                                $candidate_path = FCPATH . ltrim($candidate, '/');
                                                if (file_exists($candidate_path)) {
                                                    $ttd1_src = base_url() . ltrim($candidate, '/');
                                                }
                                            }
                                        }
                                    }

                                    if (!empty($ttd1_src)) {
                                        ?>
                                        <img src="<?=$ttd1_src?>" style="width: 100px; height: auto;">
                                        <?php
                                    } else if ($waktu) {
                                        ?>
                                        <button type="button" class="btn btn-sm btn-info copy-ttd1-link" title="Copy TTD 1 Link" data-daftar-hadir-id="<?=$daftar_hadir_id?>"><i class="fa fa-link mr-1"></i>Copy Link TTD 1</button>
                                        <?php
                                    }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td align="center">
                                    <strong><?php if ($waktu && isset($waktu->ttd_nama) && $waktu->ttd_nama != '') { echo $waktu->ttd_nama; } ?></strong>
                                </td>
                            </tr>

                        </table>
                    </td>
                    <td width="50%" valign="top">
                        <table width="100%" border="0">
                            <tr>
                                <td align="center">
                                    <strong><?php if ($waktu && isset($waktu->ttd2_jabatan) && $waktu->ttd2_jabatan != '') { echo $waktu->ttd2_jabatan; } ?></strong>
                                </td>
                            </tr>
                            <tr>
                                <td height="80px" align="center">
                                    <?php
                                    $ttd2_src = '';
                                    if ($waktu) {
                                        $candidate2 = '';
                                        if (!empty($waktu->ttd2_image)) {
                                            $candidate2 = $waktu->ttd2_image;
                                        } elseif (!empty($waktu->ttd2_img)) {
                                            $candidate2 = $waktu->ttd2_img;
                                        }

                                        if (!empty($candidate2)) {
                                            if (strpos($candidate2, 'data:') === 0 || preg_match('/^https?:\/\//i', $candidate2)) {
                                                $ttd2_src = $candidate2;
                                            } else {
                                                $candidate2_path = FCPATH . ltrim($candidate2, '/');
                                                if (file_exists($candidate2_path)) {
                                                    $ttd2_src = base_url() . ltrim($candidate2, '/');
                                                }
                                            }
                                        }
                                    }

                                    if (!empty($ttd2_src)) {
                                        ?>
                                        <img src="<?=$ttd2_src?>" style="width: 100px; height: auto;">
                                        <?php
                                    } else if ($waktu) {
                                        ?>
                                        <button type="button" class="btn btn-sm btn-info copy-ttd2-link" title="Copy TTD 2 Link" data-daftar-hadir-id="<?=$daftar_hadir_id?>"><i class="fa fa-link mr-1"></i>Copy Link TTD 2</button>
                                        <?php
                                    }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td align="center">
                                    <strong><?php if ($waktu && isset($waktu->ttd2_nama) && $waktu->ttd2_nama != '') { echo $waktu->ttd2_nama; } ?></strong>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <?php } ?>
                </tr>
            </table>
        </td>
    </tr>
</table>
<?php
$waktu_data = [];
if ($waktu_pelaksanaan) {
    foreach ($waktu_pelaksanaan as $w) {
        $waktu_data[$w->id] = $w->tanggal;
    }
}
?>
<script type="text/javascript">
    var waktu_data = <?php echo json_encode($waktu_data); ?>;
    $(document).ready(function(){
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });

        $('#tanggal_presensi_form').on('change', function() {
            var daftar_hadir_id = '<?=$daftar_hadir_id?>';
            var daftar_hadir_waktu_id = $(this).val();
            loadDaftarHadirOutput(daftar_hadir_id, daftar_hadir_waktu_id);
        });

        $('.cetak-output-daftar-hadir').on('click', function() {
            var daftar_hadir_id = '<?=$daftar_hadir_id?>';
            var daftar_hadir_waktu_id = $(this).attr('id');
            var url = '<?php echo site_url(); ?>audit/manajemen/daftar_hadir_cetak/' + btoa(daftar_hadir_id) + '/' + btoa(daftar_hadir_waktu_id);
            window.open(url, '_blank');
        });

        // Copy TTD 1 Link
        $('.copy-ttd1-link').on('click', function() {
            var daftar_hadir_id = $(this).data('daftar-hadir-id');
            var daftar_hadir_waktu_id = $('#tanggal_presensi_form').val();
            var tanggal = waktu_data[daftar_hadir_waktu_id] || '';
            var link = '<?=site_url()?>api/v1/tte/' + btoa(daftar_hadir_id) + '/' + btoa('ttd1') +'/' + btoa(tanggal);

            var tempInput = $('<input>');
            $('body').append(tempInput);
            tempInput.val(link).select();
            document.execCommand('copy');
            tempInput.remove();

            Toast.fire({
                icon: 'success',
                title: 'Link TTD 1 berhasil disalin'
            });
        });

        // Copy TTD 2 Link
        $('.copy-ttd2-link').on('click', function() {
            var daftar_hadir_id = $(this).data('daftar-hadir-id');
            var daftar_hadir_waktu_id = $('#tanggal_presensi_form').val();
            var tanggal = waktu_data[daftar_hadir_waktu_id] || '';
            var link = '<?=site_url()?>api/v1/tte/' + btoa(daftar_hadir_id) + '/' + btoa('ttd2') +'/' + btoa(tanggal);

            var tempInput = $('<input>');
            $('body').append(tempInput);
            tempInput.val(link).select();
            document.execCommand('copy');
            tempInput.remove();

            Toast.fire({
                icon: 'success',
                title: 'Link TTD 2 berhasil disalin'
            });
        });

        $('.cetak-output-pdf').on('click', function() {
            var daftar_hadir_id = '<?=$daftar_hadir_id?>';
            var daftar_hadir_waktu_id = $(this).attr('id');
            
            var url = '<?php echo site_url(); ?>audit/manajemen/daftar_hadir_cetak/' + btoa(daftar_hadir_id) + '/' + btoa(daftar_hadir_waktu_id) + '/hide-jam';
            window.open(url, '_blank');
        });
    });
</script>