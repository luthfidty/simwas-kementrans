<div class="row">
    <!-- <div class="col-sm-12">
        <h5 class="fw800 text-center text-white rounded" style="background: #0058b4;padding: 8px;font-family: sans-serif;">Monitoring Penilaian Angka Kredit Kumulatif Inspektorat Jenderal Kementerian Komunikasi dan Digital Tahun <?=$tahun?></h5>
    </div> -->
    <div class="col-sm-12" style="overflow:auto;">
        <table class="table table-sm table-bordered table-striped" id="dataTablesAK" style="width:250%;">
            <thead>
                <tr>
                    <td align="center" class="align-middle" width="1%">No</td>
                    <td align="center" class="align-middle" width="5%">Nama</td>
                    <td align="center" class="align-middle" width="3%">Jenjang</td>
                    <td align="center" class="align-middle" width="3%">Total <?=$tahun_sebelumnya?></td>
                    <td align="center" class="align-middle" width="3%">Total Angka Kredit</td>
                    <td align="center" class="align-middle" width="3%">Target KJ</td>
                    <?php
                    foreach ($list_bulan as $key => $value) {
                        ?>
                        <td align="center" class="align-middle" width="3%">Penilaian <?=$value?></td>
                        <td align="center" class="align-middle" width="3%">Total <?=$value?></td>
                        <?php
                    }
                    ?>
                    <td align="center" class="align-middle" width="2%">Aksi</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    $last_detail      = $this->wai_ak_detail_model->get_detail($row->pegawai_nip, $tahun, 'ALL');
                    $selisih_target   = $row->jenjang_target - $last_detail->nilai_angka_kredit; 
                    if ($row->nilai_angka_kredit >= $row->jenjang_target) {
                        $class_kj = 'alert-success';
                    } else {
                        if ($selisih_target < 10) {
                            $class_kj = '-';
                        } else {
                            $class_kj = '-';
                        }
                    }

                    $ak_lastyear = $this->wai_ak_detail_model->get_detail($row->pegawai_nip, $tahun, 13);
                    ?>
                    <tr>
                        <td align="center"><?=$no++?>.</td>
                        <td><?=$row->pegawai_nama?></td>
                        <td align="center"><?=$row->jenjang_nama?> - <?=$row->koefisien_nama?></td>
                        <td align="center"><?=$row->nilai_saldo * 1?></td>
                        <td align="center" class="<?=$class_kj?>" id="nilaiLastID-<?=$row->pegawai_nip?>-<?=$tahun?>"><?=$last_detail->nilai_angka_kredit * 1?></td>
                        <td align="center"><?=$row->jenjang_target * 1?></td>
                        <?php
                        foreach ($list_bulan as $key => $value) {
                            $cek_detail       = $this->wai_ak_detail_model->get_detail($row->pegawai_nip, $tahun, $key);
                            $kenaikan_pangkat = $this->wai_ak_kenaikan_model->get_kenaikan_pegawai('PANGKAT', $row->pegawai_nip, $tahun, $key);
                            $kenaikan_jenjang = $this->wai_ak_kenaikan_model->get_kenaikan_pegawai('JENJANG', $row->pegawai_nip, $tahun, $key);
                            ?>
                            <td align="center">
                                <?php
                                if ($row->closing == 1) {
                                    if ($cek_detail->penilaian_nama != '') {
                                        echo $cek_detail->penilaian_nama;
                                    } else {
                                        echo '-';
                                    }
                                } else {
                                    ?>
                                    <?= str_replace(array("\r", "\n"), '', form_dropdown('penilaian_id', $list_nilai, $cek_detail->penilaian_id, '', "id='penilaianID-$row->pegawai_nip-$tahun-$key-$cek_detail->id' class='form-control form-control-sm save-ak' style='width:100%;'")) ?>
                                    <?php
                                }
                                ?>
                            </td>
                            <td align="center" id="nilaiID-<?=$row->pegawai_nip?>-<?=$tahun?>-<?=$key?>">
                                <?=$cek_detail->nilai_angka_kredit * 1?>
                                <?php
                                if ($kenaikan_pangkat || $kenaikan_jenjang) {
                                    if ($kenaikan_pangkat) {
                                        ?>
                                        <i class="fa fa-circle float-right alert-success cpointer" style="color:green;font-size:12px;" title="Kenaikan Pangkat <?php if ($kenaikan_pangkat->keterangan != '') { echo $kenaikan_pangkat->keterangan; } ?>"></i>
                                        <?php
                                    }
                                    if ($kenaikan_jenjang) {
                                        ?>
                                        <i class="fa fa-circle float-right alert-primary cpointer mr-1" style="color:blue;font-size:12px;" title="Kenaikan Jenjang <?php if ($kenaikan_jenjang->keterangan != '') { echo $kenaikan_jenjang->keterangan; } ?>"></i>
                                        <?php
                                    }
                                }
                                ?>
                            </td>
                            <?php
                        }
                        ?>
                        <td align="center">
                            <?php
                            if ($ak_lastyear && $row->closing == '0') {
                                ?>
                                <button type="button" class="btn btn-xs btn-success closing-angka-kredit fs14 fw200" id="<?=$tahun?>-<?=$row->pegawai_nip?>" title="Closing Angka Kredit"><i class="fa fa-check"></i></button>
                                <?php
                            }
                            ?>
                            <?php
                            if ($selisih_target < 0) {
                                ?>
                                <?php if ($row->jabatan_eksisting != $row->jabatan_target) { 
                                    ?>
                                    <button type="button" class="btn btn-xs btn-primary manage-kenaikan fs14 fw200" id="<?=$tahun?>-PANGKAT & JENJANG-<?=$row->pegawai_id?>-<?=$row->pegawai_nip?>" title="Naik Pangkat & Jenjang"><i class="fa fa-upload"></i></button>
                                    <?php 
                                } else {
                                    ?>
                                    <button type="button" class="btn btn-xs btn-success manage-kenaikan fs14 fw200" id="<?=$tahun?>-PANGKAT-<?=$row->pegawai_id?>-<?=$row->pegawai_nip?>" title="Naik Pangkat"><i class="fa fa-upload"></i></button>
                                    <?php
                                } 
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
            </div>
            <div class="col-sm-2">
                <table class="table table-sm table-bordered mb-0 mt-3">
                    <tr>
                        <td colspan="2" align="center">Indikator Status</td>
                    </tr>
                    <tr>
                        <td width="1%" align="center"><i class="fa fa-circle float-right alert-success cpointer mt-1" style="color:green;font-size:12px;" title="Kenaikan Pangkat"></i></td>
                        <td>Kenaikan Pangkat</td>
                    </tr>
                    <tr>
                        <td width="1%" align="center"><i class="fa fa-circle float-right alert-primary cpointer mt-1" style="color:blue;font-size:12px;" title="Kenaikan Jenjang"></i></td>
                        <td>Kenaikan Jenjang</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$("#dataTablesAK").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"ordering": false,
			"searching": true,
			"info": true,
            "fixedColumns": {
                leftColumns: 3
            },
            "buttons": [
                'colvis',
                'copyHtml5',
                // 'csvHtml5',
                // 'excelHtml5',
                // 'pdfHtml5',
                // 'print'
			],
		});
	});
</script>