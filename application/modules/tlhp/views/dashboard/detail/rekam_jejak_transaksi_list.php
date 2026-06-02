<div class="row">
    <div class="col-sm-12">
        <button type="button" class="btn btn-tool btn-default manage-transaksi mt-2 mb-0 mx-2"><i class="fas fa-plus"></i> Tambah Data</button>
    </div>
    <div class="col-sm-12">
        <table class="table table-sm table-bordered ffSystemUi" id="dataTablesRJ">
            <thead style="background: #323d90;color: white;">
                <tr>
                    <td align="center" class="tvalign" width="1%">No</td>
                    <td align="center" class="tvalign" width="25%" colspan="2">Nama</td>
                    <td align="center" class="tvalign" width="15%">NIP</td>
                    <td align="center" class="tvalign" width="30%">Jabatan</td>
                    <td align="center" class="tvalign" width="30%">Satuan Kerja</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    $result_bpk      = $this->rekam_jejak_pegawai_model->get_list_eksternal('ALL', 'ALL', 'ALL', 'ALL', $row['id'], 'ALL');
                    $result_bpk2     = $this->rekam_jejak_pegawai_model->get_list_eksternal_terkait('ALL', 'ALL', 'ALL', 'ALL', $row['id'], 'ALL');
                    $result_apip     = $this->rekam_jejak_pegawai_model->get_list_internal('ALL', 'ALL', 'ALL', 'ALL', $row['id'], 'ALL');
                    $result_apip2    = $this->rekam_jejak_pegawai_model->get_list_internal_terkait('ALL', 'ALL', 'ALL', 'ALL', $row['id'], 'ALL');
                    $result_lhkpn    = $this->rekam_jejak_pegawai_model->get_list_pemantauan('LHKPN', $row['id']);
                    $result_medsos   = $this->rekam_jejak_pegawai_model->get_list_pemantauan('Media Sosial', $row['id']);
                    $result_dumaswbs = $this->rekam_jejak_pegawai_model->get_list_pemantauan('Dumas & WBS', $row['id']);
                    $result_lainnya  = $this->rekam_jejak_pegawai_model->get_list_pemantauan('Observasi Lainnya', $row['id']);
                    // if ($data[$i]['instansi_penerbit'] == 'APIP') {
                    // 	if($data[$i]['rekomendasi_status'] == 1){
                    // 		$status = "Sesuai";
                    // 		$background = "#28a745";
                    // 	}else if($data[$i]['rekomendasi_status'] == 2){
                    // 		$status = "Belum Sesuai";
                    // 		$background = "#dc3545";
                    // 	}else if($data[$i]['rekomendasi_status'] == 3){
                    // 		$status = "Belum Ditindaklanjuti";
                    // 		$background = "#808080";
                    // 	}else if($data[$i]['rekomendasi_status'] == 4){
                    // 		$status = "Tidak Dapat Ditindak Lanjuti";
                    // 		$background = "#17a2b8";
                    // 	}else{
                    // 		$status = "Belum Ditindaklanjuti";
                    // 		$background = "#808080";
                    // 	}
                    // } else {
                    // 	if($data[$i]['rekomendasi_status'] == 1){
                    // 		$status = "On Progress";
                    // 		$background = "#efb300";
                    // 	}else if($data[$i]['rekomendasi_status'] == 2){
                    // 		$status = "Belum Sesuai";
                    // 		$background = "#dc3545";
                    // 	}else if($data[$i]['rekomendasi_status'] == 3){
                    // 		$status = "Tidak Dapat Ditindak Lanjuti";
                    // 		$background = "#17a2b8";
                    // 	}else if($data[$i]['rekomendasi_status'] == 4){
                    // 		$status = "Sudah Sesuai";
                    // 		$background = "#28a745";
                    // 	}else{
                    // 		$status = "Belum Ditindaklanjuti";
                    // 		$background = "#808080";
                    // 	}
                    // }

                    ?>
                    <tr style="background: #d8f1ff;">
                        <td align="center"><?=$no++?>.</td>
                        <td align="center" class="fw800" width="1%">
                            <img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> 
                        </td>
                        <td class="fw800 tvalign">
                            <?=$row['nama']?> 
                        </td>
                        <td class="tvalign"><?php if ($row['nip'] != '') { echo $row['nip']; } else { echo '-'; } ?></td>
                        <td class="tvalign"><?php if ($row['jabatan'] != '') { echo $row['jabatan']; } else { echo '-'; } ?></td>
                        <td class="tvalign"><?php if ($row['satker'] != '') { echo $row['satker']; } else { echo '-'; } ?></td>
                    </tr>
                    <?php
                    if ($result_bpk || $result_bpk2) {
                        ?>
                        <tr style="background: beige;">
                            <td align="center" class="fw600" colspan="6">TEMUAN BPK - BADAN PEMERIKSA KEUANGAN</td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <tr>
                            <td colspan="6" class="p-0">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <td align="center" class="tvalign" width="30%" colspan="2">Temuan</td>
                                            <td align="center" class="tvalign" width="20%">Rekomendasi</td>
                                            <td align="center" class="tvalign" width="5%">Status Rekomendasi</td>
                                            <td align="center" class="tvalign" width="5%">Kategori</td>
                                            <td align="center" class="tvalign" width="20%">Keterangan</td>
                                            <td align="center" class="tvalign" width="20%">Pejabat Terkait</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($result_bpk as $row_bpk) {
                                            if ($row_bpk->rekomendasi_status == 1){
                                                $sts_bpk = "On Progress";
                                                $bg_bpk  = "#efb300";
                                            } else if ($row_bpk->rekomendasi_status == 2){
                                                $sts_bpk = "Belum Sesuai";
                                                $bg_bpk  = "#dc3545";
                                            } else if ($row_bpk->rekomendasi_status == 3){
                                                $sts_bpk = "Tidak Dapat Ditindak Lanjuti";
                                                $bg_bpk  = "#17a2b8";
                                            } else if ($row_bpk->rekomendasi_status == 4){
                                                $sts_bpk = "Sesuai";
                                                $bg_bpk  = "#28a745";
                                            } else {
                                                $sts_bpk = "Belum Ditindaklanjuti";
                                                $bg_bpk  = "#808080";
                                            }

                                            $result_bpk_terkait = $this->rekam_jejak_pegawai_model->get_list_eksternal_terkait('ALL', 'ALL', 'ALL', 'ALL', 'ALL', $row_bpk->rekomendasi_satker_id);
                                            ?>
                                            <tr class="open-detail-bpk" id="<?=$row_bpk->lhp_id?>:<?=$row_bpk->rekomendasi_id?>:<?=$row_bpk->instansi_penerbit?>">
                                                <td colspan="2">
                                                    <u><?=$row_bpk->tahun_audit?> - <?=$row_bpk->lhp_judul?></u><br>
                                                    <?=$row_bpk->temuan_deskripsi?>
                                                </td>
                                                <td><?=$row_bpk->rekomendasi_deskripsi?></td>
                                                <td align="center" class="fw800 text-white" style="background: <?=$bg_bpk?>;">
                                                    <?=$sts_bpk?>
                                                </td>
                                                <td align="center"><?=$row_bpk->kategori?></td>
                                                <td><?=$row_bpk->keterangan?></td>
                                                <td>
                                                    <?php
                                                    if ($result_bpk_terkait) {
                                                        echo '<ul class="fa-ul">';
                                                        foreach ($result_bpk_terkait as $row_bpk_terkait) {
                                                            ?>
                                                            <li ><span class="fa-li"><i class="far fa-user"></i></span>
                                                                <?=$row_bpk_terkait->kategori?> - <?=$row_bpk_terkait->nama?>
                                                                <?php
                                                                if ($row_bpk_terkait->file_pendukung != null) {
                                                                    ?>
                                                                    <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row_bpk_terkait->file_pendukung?>" target="_blank">(<?=$row_bpk_terkait->nomor_sk?>)</a>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </li>
                                                            <?php
                                                        }
                                                        echo '</ul>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                        
                                        <!-- SEBAGAI PEJABAT TERKAIT -->
                                        <?php
                                        foreach ($result_bpk2 as $row_bpk2) {
                                            if ($row_bpk2->rekomendasi_status == 1){
                                                $sts_bpk2 = "On Progress";
                                                $bg_bpk2  = "#efb300";
                                            } else if ($row_bpk2->rekomendasi_status == 2){
                                                $sts_bpk2 = "Belum Sesuai";
                                                $bg_bpk2  = "#dc3545";
                                            } else if ($row_bpk2->rekomendasi_status == 3){
                                                $sts_bpk2 = "Tidak Dapat Ditindak Lanjuti";
                                                $bg_bpk2  = "#17a2b8";
                                            } else if ($row_bpk2->rekomendasi_status == 4){
                                                $sts_bpk2 = "Sesuai";
                                                $bg_bpk2  = "#28a745";
                                            } else {
                                                $sts_bpk2 = "Belum Ditindaklanjuti";
                                                $bg_bpk2  = "#808080";
                                            }

                                            $result_bpk_terkait2 = $this->rekam_jejak_pegawai_model->get_list_eksternal_terkait('ALL', 'ALL', 'ALL', 'ALL', 'ALL', $row_bpk2->rekomendasi_satker_id);
                                            ?>
                                            <tr class="open-detail-bpk" id="<?=$row_bpk2->lhp_id?>:<?=$row_bpk2->rekomendasi_id?>:<?=$row_bpk2->instansi_penerbit?>">
                                                <td colspan="2">
                                                    <u><?=$row_bpk2->tahun_audit?> - <?=$row_bpk2->lhp_judul?></u><br>
                                                    <?=$row_bpk2->temuan_deskripsi?>
                                                </td>
                                                <td><?=$row_bpk2->rekomendasi_deskripsi?></td>
                                                <td align="center" class="fw800 text-white" style="background: <?=$bg_bpk2?>;">
                                                    <?=$sts_bpk2?>
                                                </td>
                                                <td align="center"><?=$row_bpk2->kategori?></td>
                                                <td><?=$row_bpk2->keterangan?></td>
                                                <td>
                                                    <?php
                                                    if ($result_bpk_terkait2) {
                                                        echo '<ul class="fa-ul">';
                                                        foreach ($result_bpk_terkait2 as $row_bpk2_terkait) {
                                                            ?>
                                                            <li ><span class="fa-li"><i class="far fa-user"></i></span>
                                                                <?=$row_bpk2_terkait->kategori?> - <?=$row_bpk2_terkait->nama?>
                                                                <?php
                                                                if ($row_bpk2_terkait->file_pendukung != null) {
                                                                    ?>
                                                                    <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row_bpk2_terkait->file_pendukung?>" target="_blank">(<?=$row_bpk2_terkait->nomor_sk?>)</a>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </li>
                                                            <?php
                                                        }
                                                        echo '</ul>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <?php
                    }

                    if ($result_apip || $result_apip2) {
                        ?>
                        <tr style="background: beige;">
                            <td align="center" class="fw600" colspan="6">TEMUAN APIP - KEMENTERIAN KOMUNIKASI DAN DIGITAL</td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <tr>
                            <td colspan="6" class="p-0">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <td align="center" class="tvalign" width="30%" colspan="2">Temuan</td>
                                            <td align="center" class="tvalign" width="20%">Rekomendasi</td>
                                            <td align="center" class="tvalign" width="5%">Status Rekomendasi</td>
                                            <td align="center" class="tvalign" width="5%">Kategori</td>
                                            <td align="center" class="tvalign" width="20%">Keterangan</td>
                                            <td align="center" class="tvalign" width="20%">Pejabat Terkait</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($result_apip as $row_apip) {
                                            if ($row_apip->rekomendasi_status == 1){
                                                $sts_apip = "Sesuai";
                                                $bg_apip  = "#28a745";
                                            } else if ($row_apip->rekomendasi_status == 2){
                                                $sts_apip = "Belum Sesuai";
                                                $bg_apip  = "#dc3545";
                                            } else if ($row_apip->rekomendasi_status == 3){
                                                $sts_apip = "Belum Ditindaklanjuti";
                                                $bg_apip  = "#808080";
                                            } else if ($row_apip->rekomendasi_status == 4){
                                                $sts_apip = "Tidak Dapat Ditindak Lanjuti";
                                                $bg_apip  = "#17a2b8";
                                            } else {
                                                $sts_apip = "Belum Ditindaklanjuti";
                                                $bg_apip  = "#808080";
                                            }

                                            $result_apip_terkait = $this->rekam_jejak_pegawai_model->get_list_internal_terkait('ALL', 'ALL', 'ALL', 'ALL', 'ALL', $row_apip->internal_tlhp_rekomendasi_id);
                                            ?>
                                            <tr class="open-detail-apip" id="<?=$row_apip->lhp_id?>:<?=$row_apip->rekomendasi_id?>:<?=$row_apip->instansi_penerbit?>">
                                                <td colspan="2">
                                                    <u><?=$row_apip->tahun_audit?> - <?=$row_apip->lhp_judul?></u><br>
                                                    <?=$row_apip->temuan_deskripsi?>
                                                </td>
                                                <td><?=$row_apip->rekomendasi_deskripsi?></td>
                                                <td align="center" class="fw800 text-white" style="background: <?=$bg_apip?>;">
                                                    <?=$sts_apip?>
                                                </td>
                                                <td align="center"><?=$row_apip->kategori?></td>
                                                <td><?=$row_apip->keterangan?></td>
                                                <td>
                                                    <?php
                                                    if ($result_apip_terkait) {
                                                        echo '<ul class="fa-ul">';
                                                        foreach ($result_apip_terkait as $row_apip_terkait) {
                                                            ?>
                                                            <li ><span class="fa-li"><i class="far fa-user"></i></span>
                                                                <?=$row_apip_terkait->kategori?> - <?=$row_apip_terkait->nama?>
                                                                <?php
                                                                if ($row_apip_terkait->file_pendukung != null) {
                                                                    ?>
                                                                    <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row_apip_terkait->file_pendukung?>" target="_blank">(<?=$row_apip_terkait->nomor_sk?>)</a>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </li>
                                                            <?php
                                                        }
                                                        echo '</ul>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>

                                        <!-- SEBAGAI PEJABAT TERKAIT -->
                                        <?php
                                        foreach ($result_apip2 as $row_apip2) {
                                            if ($row_apip2->rekomendasi_status == 1){
                                                $sts_apip = "Sesuai";
                                                $bg_apip  = "#28a745";
                                            } else if ($row_apip2->rekomendasi_status == 2){
                                                $sts_apip = "Belum Sesuai";
                                                $bg_apip  = "#dc3545";
                                            } else if ($row_apip2->rekomendasi_status == 3){
                                                $sts_apip = "Belum Ditindaklanjuti";
                                                $bg_apip  = "#808080";
                                            } else if ($row_apip2->rekomendasi_status == 4){
                                                $sts_apip = "Tidak Dapat Ditindak Lanjuti";
                                                $bg_apip  = "#17a2b8";
                                            } else {
                                                $sts_apip = "Belum Ditindaklanjuti";
                                                $bg_apip  = "#808080";
                                            }

                                            $result_apip_terkait2 = $this->rekam_jejak_pegawai_model->get_list_internal_terkait('ALL', 'ALL', 'ALL', 'ALL', 'ALL', $row_apip2->internal_tlhp_rekomendasi_id);
                                            ?>
                                            <tr class="open-detail-apip" id="<?=$row_apip2->lhp_id?>:<?=$row_apip2->rekomendasi_id?>:<?=$row_apip2->instansi_penerbit?>">
                                                <td colspan="2">
                                                    <u><?=$row_apip2->tahun_audit?> - <?=$row_apip2->lhp_judul?></u><br>
                                                    <?=$row_apip2->temuan_deskripsi?>
                                                </td>
                                                <td><?=$row_apip2->rekomendasi_deskripsi?></td>
                                                <td align="center" class="fw800 text-white" style="background: <?=$bg_apip?>;">
                                                    <?=$sts_apip?>
                                                </td>
                                                <td align="center"><?=$row_apip2->kategori?></td>
                                                <td><?=$row_apip2->keterangan?></td>
                                                <td>
                                                    <?php
                                                    if ($result_apip_terkait2) {
                                                        echo '<ul class="fa-ul">';
                                                        foreach ($result_apip_terkait2 as $row_apip_terkait2) {
                                                            ?>
                                                            <li ><span class="fa-li"><i class="far fa-user"></i></span>
                                                                <?=$row_apip_terkait2->kategori?> - <?=$row_apip_terkait2->nama?>
                                                                <?php
                                                                if ($row_apip_terkait2->file_pendukung != null) {
                                                                    ?>
                                                                    <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row_apip_terkait2->file_pendukung?>" target="_blank">(<?=$row_apip_terkait2->nomor_sk?>)</a>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </li>
                                                            <?php
                                                        }
                                                        echo '</ul>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <?php
                    }

                    if ($result_lhkpn) {
                        ?>
                        <tr style="background: beige;">
                            <td align="center" class="fw600" colspan="6">PEMANTAUAN LHKPN</td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <tr>
                            <td colspan="6" class="p-0">
                                <table class="table table-sm table-bordered mb-0">
                                    <tbody>
                                        <?php
                                        foreach ($result_lhkpn as $row_lhkpn) {
                                            $bukti_lhkpn = $this->rekam_jejak_pegawai_lampiran_model->get_list($row_lhkpn->id, 'ALL');
                                            ?>
                                            <tr class="open-detail-lhkpn" id="<?=$row_lhkpn->uraian?>">
                                                <td>
                                                    <?php if ($row_lhkpn->periode != '') { echo '<b>'.tanggal2($row_lhkpn->periode).'</b>'; } ?><?=$row_lhkpn->uraian?>
                                                    <?php
                                                    if ($bukti_lhkpn) {
                                                        ?>
                                                        <hr class="hr-dash my-2">
                                                        <div class="content-file">
                                                            <div class="row">
                                                                <div class="col-sm-12 mt-0">
                                                                    <span class="ffSystemUi fw600 text-dark">Bukti Dukung :</span>
                                                                </div>
                                                                <?php
                                                                foreach ($bukti_lhkpn as $row_bukti_lhkpn) {
                                                                    ?>
                                                                    <div class="col-sm-4 mt-2">
                                                                        <ul class="products-list ul-attachment border rounded p-2">
                                                                            <li class="item item-attachment mb-0 p-0">
                                                                                <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_bukti_lhkpn->file_tipe))?></div>
                                                                                <div class="product-info item-attachment-info" id="product-info">
                                                                                    <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row_bukti_lhkpn->file_pendukung?>" target="_blank" class="product-title"><?=$row_bukti_lhkpn->file_pendukung?></a><br>
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                </td>
                                                <td width="1%">
                                                    <button type="button" class="btn btn-sm btn-warning edit-transaksi" id="<?=$row_lhkpn->id?>"><i class="fa fa-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <?php
                    }

                    if ($result_medsos) {
                        ?>
                        <tr style="background: beige;">
                            <td align="center" class="fw600" colspan="6">PEMANTAUAN MEDIA SOSIAL</td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <tr>
                            <td colspan="6" class="p-0">
                                <table class="table table-sm table-bordered mb-0">
                                    <tbody>
                                        <?php
                                        foreach ($result_medsos as $row_medsos) {
                                            $bukti_medsos = $this->rekam_jejak_pegawai_lampiran_model->get_list($row_medsos->id, 'ALL');
                                            ?>
                                            <tr class="open-detail-medsos" id="<?=$row_medsos->uraian?>">
                                                <td>
                                                    <?php if ($row_medsos->periode != '') { echo '<b>'.tanggal2($row_medsos->periode).'</b>'; } ?><?=$row_medsos->uraian?>
                                                    <?php
                                                    if ($bukti_medsos) {
                                                        ?>
                                                        <hr class="hr-dash my-2">
                                                        <div class="content-file">
                                                            <div class="row">
                                                                <div class="col-sm-12 mt-0">
                                                                    <span class="ffSystemUi fw600 text-dark">Bukti Dukung :</span>
                                                                </div>
                                                                <?php
                                                                foreach ($bukti_medsos as $row_bukti_medsos) {
                                                                    ?>
                                                                    <div class="col-sm-4 mt-2">
                                                                        <ul class="products-list ul-attachment border rounded p-2">
                                                                            <li class="item item-attachment mb-0 p-0">
                                                                                <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_bukti_medsos->file_tipe))?></div>
                                                                                <div class="product-info item-attachment-info" id="product-info">
                                                                                    <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row_bukti_medsos->file_pendukung?>" target="_blank" class="product-title"><?=$row_bukti_medsos->file_pendukung?></a><br>
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                </td>
                                                <td width="1%">
                                                    <button type="button" class="btn btn-sm btn-warning edit-transaksi" id="<?=$row_medsos->id?>"><i class="fa fa-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <?php
                    }

                    if ($result_dumaswbs) {
                        ?>
                        <tr style="background: beige;">
                            <td align="center" class="fw600" colspan="6">PEMANTAUAN DUMAS & WBS</td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <tr>
                            <td colspan="6" class="p-0">
                                <table class="table table-sm table-bordered mb-0">
                                    <tbody>
                                        <?php
                                        foreach ($result_dumaswbs as $row_dumaswbs) {
                                            $bukti_dumaswbs = $this->rekam_jejak_pegawai_lampiran_model->get_list($row_dumaswbs->id, 'ALL');
                                            ?>
                                            <tr class="open-detail-dumaswbs" id="<?=$row_dumaswbs->uraian?>">
                                                <td>
                                                    <?php if ($row_dumaswbs->periode != '') { echo '<b>'.tanggal2($row_dumaswbs->periode).'</b>'; } ?><?=$row_dumaswbs->uraian?>
                                                    <?php
                                                    if ($bukti_dumaswbs) {
                                                        ?>
                                                        <hr class="hr-dash my-2">
                                                        <div class="content-file">
                                                            <div class="row">
                                                                <div class="col-sm-12 mt-0">
                                                                    <span class="ffSystemUi fw600 text-dark">Bukti Dukung :</span>
                                                                </div>
                                                                <?php
                                                                foreach ($bukti_dumaswbs as $row_bukti_dumaswbs) {
                                                                    ?>
                                                                    <div class="col-sm-4 mt-2">
                                                                        <ul class="products-list ul-attachment border rounded p-2">
                                                                            <li class="item item-attachment mb-0 p-0">
                                                                                <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_bukti_dumaswbs->file_tipe))?></div>
                                                                                <div class="product-info item-attachment-info" id="product-info">
                                                                                    <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row_bukti_dumaswbs->file_pendukung?>" target="_blank" class="product-title"><?=$row_bukti_dumaswbs->file_pendukung?></a><br>
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                </td>
                                                <td width="1%">
                                                    <button type="button" class="btn btn-sm btn-warning edit-transaksi" id="<?=$row_dumaswbs->id?>"><i class="fa fa-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <?php
                    }

                    if ($result_lainnya) {
                        ?>
                        <tr style="background: beige;">
                            <td align="center" class="fw600" colspan="6">PEMANTAUAN OBSERVASI LAINNYA</td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <tr>
                            <td colspan="6" class="p-0">
                                <table class="table table-sm table-bordered mb-0">
                                    <tbody>
                                        <?php
                                        foreach ($result_lainnya as $row_lainnya) {
                                            $bukti_lainnya = $this->rekam_jejak_pegawai_lampiran_model->get_list($row_lainnya->id, 'ALL');
                                            ?>
                                            <tr class="open-detail-lainnya" id="<?=$row_lainnya->uraian?>">
                                                <td>
                                                    <?php if ($row_lainnya->periode != '') { echo '<b>'.tanggal2($row_lainnya->periode).'</b>'; } ?><?=$row_lainnya->uraian?>
                                                    <?php
                                                    if ($bukti_lainnya) {
                                                        ?>
                                                        <hr class="hr-dash my-2">
                                                        <div class="content-file">
                                                            <div class="row">
                                                                <div class="col-sm-12 mt-0">
                                                                    <span class="ffSystemUi fw600 text-dark">Bukti Dukung :</span>
                                                                </div>
                                                                <?php
                                                                foreach ($bukti_lainnya as $row_bukti_lainnya) {
                                                                    ?>
                                                                    <div class="col-sm-4 mt-2">
                                                                        <ul class="products-list ul-attachment border rounded p-2">
                                                                            <li class="item item-attachment mb-0 p-0">
                                                                                <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_bukti_lainnya->file_tipe))?></div>
                                                                                <div class="product-info item-attachment-info" id="product-info">
                                                                                    <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row_bukti_lainnya->file_pendukung?>" target="_blank" class="product-title"><?=$row_bukti_lainnya->file_pendukung?></a><br>
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                </td>
                                                <td width="1%">
                                                    <button type="button" class="btn btn-sm btn-warning edit-transaksi" id="<?=$row_lainnya->id?>"><i class="fa fa-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <?php
                    }

                    if (!$result_bpk && !$result_apip && !$result_lhkpn && !$result_medsos && !$result_dumaswbs && !$result_lainnya) {
                        ?>
                        <tr style="background: #d8d8d8;">
                            <td align="center" class="fw600" colspan="6"><i class="fa fa-info-circle mr-2"></i>Tidak ditemukan riwayat rekam jejak</td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                            <td class="d-none"></td>
                        </tr>
                        <?php
                    }
                    ?>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$("#dataTablesRJ").dataTable({
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"ordering": false,
			"searching": false,
			"info": false,
		});
	});

	$('.open-detail-bpk').dblclick(function(){
		var ex = $(this).attr('id').split(':');
		window.open('<?=site_url()?>tlhp/eksternal/tindaklanjut/'+btoa(ex[1]), '_blank');
	})
</script>