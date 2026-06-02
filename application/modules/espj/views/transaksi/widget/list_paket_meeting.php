<?php
if ($header) {
    ?>
    <table class="table table-sm table-bordered mt-3 mb-1" width="100%">
        <tr style="background: beige;">
            <td align="center" colspan="10" class="fw800">INFORMASI RINCIAN BIAYA</td>
        </tr>
        <tr>
            <td colspan="2" width="10%">Uraian SPJ</td>
            <td align="center" width="1%">:</td>
            <td colspan="7"><?=$header->uraian?></td>
        </tr>
        <?php
        if ($header->kategori == 2)
        {
            ?>
            <tr style="background: beige;">
                <td align="center" colspan="5" width="60%">Kategori SPJ</td>
                <td align="center" width="10%">Pax</td>
                <td align="center" width="10%">Harga</td>
                <td align="center" width="10%">Jumlah</td>
                <td align="center" width="10%">Hari</td>
                <td align="center" width="10%">Total</td>
            </tr>
            <?php
        }
        ?>
        <?php
        $no      = 1;
        $tjumlah = 0;
        foreach ($detail_rinci as $row)
        {
            if ($row->kategori == 1)
            {
                $kategori_spj = 'Fullboard';
            }
            else if ($row->kategori == 2)
            {
                $kategori_spj = 'Fullday';
            }
            else if ($row->kategori == 3)
            {
                $kategori_spj = 'Halfday';
            }
            else if ($row->kategori == 4)
            {
                $kategori_spj = 'Room Only';
            }
            else if ($row->kategori == 5)
            {
                $kategori_spj = 'Additional';
            }
            else
            {
                $kategori_spj = 'Non Perjadin';
            }

            if ($row->keterangan != '')
            {
                $keterangan_spj = '<i class="fcgrey ml-1">('.$row->keterangan.')</i>';
            }
            else
            {
                $keterangan_spj = '';
            }

            $jumlah_biaya = ($row->kuantitas * 1) * ($row->harga * 1);
            $total_biaya  = $jumlah_biaya * ($row->hari * 1);
            $tjumlah += $row->jumlah * 1;
            ?>
            <?php
            if ($header->kategori == 2)
            {
                ?>
                <tr>
                    <td colspan="5">
                        <?php if ($header->kategori == 1) { echo $row->jenis_belanja.' - ('.$row->jenis_belanja_sub_akun.') '.$row->jenis_belanja_sub.' - '.$row->jenis_belanja_sub_detail; } else { echo $kategori_spj.''.$keterangan_spj; } ?>
                    </td>
                    <td align="center"><?=rupiah2($row->kuantitas * 1)?> Qty</td>
                    <td align="right"><?=rupiah2($row->harga * 1)?></td>
                    <td align="right"><?=rupiah2($jumlah_biaya)?></td>
                    <td align="center"><?=rupiah2($row->hari * 1)?> Hari</td>
                    <td align="right"><?=rupiah2($total_biaya)?></td>
                </tr>
                <?php
            }
            ?>
            <?php
        }
        ?>
        <tr>
            <td colspan="7">&nbsp;</td>
            <td align="center" class="fw800">Jumlah</td>
            <td colspan="2" align="right" class="fw800"><?=rupiah2($tjumlah)?></td>
        </tr>
        <?php
        $jenis_pajak = json_decode($header->pajak_jenis);
        ?>
        <tr>
            <td align="center" colspan="7" style="background: beige;"></td>
            <td align="center" colspan="3" style="background: beige;">Dasar Pengenaan Pajak</td>
        </tr>
        <tr>
            <td colspan="7">
                <?php
                if ($detail_bukti)
                {
                    echo "<ul class='mb-0'>";
                    foreach ($detail_bukti as $row_bukti)
                    {
                        ?>
                        <li class="ml-2" style="border-bottom: 1px dashed #b2b2b2;">
                            <a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_bukti->file_pendukung?>" target="_blank">
                                <?=$row_bukti->file_pendukung?>
                                <?php
                                if (trim($row_bukti->keterangan) != '')
                                {
                                    echo '<span class="fcgrey">(<i>'.$row_bukti->keterangan.'</i>)</span>';
                                }
                                ?>
                            </a>
                        </li>
                        <?php
                    }
                    echo "</ul>";
                }
                else
                {
                    ?>
                    <center>
                        <h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> Bukti lampiran tidak tersedia</h6>
                    </center>
                    <?php
                }
                ?>
            </td>
            <td align="right">DPP</td>
            <td align="right" colspan="2"><?=rupiah2($header->pajak_dpp)?></td>
        </tr>
        <tr style="background: beige;">
            <td align="center" colspan="4" width="30%">
                Catatan PPK
            </td>
            <td align="center" colspan="3" width="30%">
                Catatan Bendahara
            </td>
            <td align="center">Jenis Pajak</td>
            <td align="center" colspan="2">Nominal Pajak</td>
        </tr>
        <?php
        if ($jenis_pajak)
        {
            $no_pajak = 1;
            $tpajak = 0;
            foreach ($jenis_pajak as $key => $value)
            {
                $master_pajak = $this->spj_non_model->get_jenis_pajak($value->jenis_pajak_id);
                $tpajak += $value->jenis_pajak_nominal * 1;
                ?>
                <tr>
                    <?php
                    if ($no_pajak == 1)
                    {
                        ?>
                        <td align="center" colspan="4" rowspan="<?=COUNT($jenis_pajak) + 1?>"><?php if (trim($header->catatan_ppk) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$header->catatan_ppk."</span>"; }?></td>
                        <td align="center" colspan="3" rowspan="<?=COUNT($jenis_pajak) + 1?>"><?php if (trim($header->catatan_bendahara) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$header->catatan_bendahara."</span>"; }?></td>
                        <?php
                    }
                    ?>
                    <td align="right"><?=$master_pajak->nama?> (<?=$value->jenis_pajak_tarif * 1?>%)</td>
                    <td colspan="2" align="right"><?=rupiah2($value->jenis_pajak_nominal)?></td>
                </tr>
                <?php
                $no_pajak++;
            }
        }
        else
        {
            ?>
            <tr>
                <td align="center" colspan="4" rowspan="2">
                    <?php if (trim($header->catatan_ppk) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$header->catatan_ppk."</span>"; }?>
                </td>
                <td align="center" colspan="3" rowspan="2">
                    <?php if (trim($header->catatan_bendahara) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$header->catatan_bendahara."</span>"; }?>
                </td>
                <td align="center" colspan="3"><i class="fw200 fcgrey"><i class="fa fa-info-circle mr-1"></i>Pajak tidak tersedia</i></td>
            </tr>
            <?php
        }
        ?>
        <tr>
            <td align="center" class="fw800">Jumlah</td>
            <td colspan="2" align="right" class="fw800"><?=rupiah2($tpajak)?></td>
        </tr>
        <tr>
            <td colspan="4" align="center" class="fw800">
                <span>YANG MENGAJUKAN</span><br>
                <?php
                if ($header->ttd == 0)
                {
                    echo '<h4 class="fw200 text-center py-4 mx-4 mt-1 fs16" style="color: #ccc;border: 1px dashed #ccc;"><i>&nbsp;</i></h4>';
                    echo $header->pegawai_nama;
                }
                else
                {
                    echo '<img src="'.$header->ttd_pelaksana.'" style="width: 50%;">';
                    ?>
                    <br><?=$header->pegawai_nama?><br>
                    <?php if ($header->ttd_by_name_pelaksana != '') { echo "<i class='fw200 fs12 fcgrey'>signature by ".$header->ttd_by_name_pelaksana." <br> ".$header->ttd_on."</i>"; } else { echo "<i class='fw200 fs12 fcgrey'>signature by System - ".$header->ttd_on."</i>"; } ?>
                    <?php
                }
                ?>
            </td>
            <td colspan="3" align="center" class="fw800">
                <span>PENERIMA UANG</span><br>
                <?php
                if ($header->ttd_penerima == 0)
                {
                    echo '<h4 class="fw200 text-center py-4 mx-4 mt-1 fs16" style="color: #ccc;border: 1px dashed #ccc;"><i>&nbsp;</i></h4>';
                    echo $header->ttd_nama_penerima;
                }
                else
                {
                    echo '<img src="'.$header->ttd_penerima_img.'" style="width: 50%;">';
                    ?>
                    <br><?=$header->ttd_nama_penerima?><br>
                    <?php if ($header->ttd_by_name_penerima != '') { echo "<i class='fw200 fs12 fcgrey'>signature by ".$header->ttd_by_name_pelaksana." <br> ".$header->ttd_on_penerima."</i>"; } else { echo "<i class='fw200 fs12 fcgrey'>signature by System - ".$header->ttd_on_penerima."</i>"; } ?>
                    <?php
                }
                ?>
            </td>
            <td colspan="3" width="30%">
                <div class="col-sm-12">
                    <span class="fw800 fs14"><i class="fa fa-location-arrow fcgreen mr-1 fs12"></i> Status Pengajuan</span>
                    <div class="card p-2 mb-2 mt-1" style="border: 1px dashed grey;box-shadow: none;">
                        <span class="fw800" style="color: <?=$status_color?>;font-family: 'Source Sans Pro';text-align: -webkit-center;font-size: 20px;"><?=$status?></span>
                    </div>
                    <a href="<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/<?=base64_encode($header->id)?>" class="btn btn-sm btn-block btn-default mb-1" target="_blank"><i class="fa fa-search mr-2"></i>Rincian</a>
                </div>
            </td>
        </tr>
    </table>
    <?php
} else {
    ?>
    <div class="alert alert-default mt-3 mb-2" style="background:antiquewhite;"><i class="fa fa-info-circle mr-2"></i>Data tidak tersedia, silahkan klik formulir dibawah jika ingin menambahkan <?php if ($kategori == 2) { echo 'Paket Meeting'; } else { echo 'Non Perjadin'; } ?></div>
    <a href="<?=site_url()?>espj/transaksi/<?php if ($kategori == 2) { echo 'pengajuan_paket_meeting'; } else { echo 'pengajuan_nonperjadin'; } ?>/?ref_no=<?=base64_encode($detail_penugasan->nomor_st)?>" target="_blank" class="btn btn-sm btn-default mb-1">Formulir <?php if ($kategori == 2) { echo 'Paket Meeting'; } else { echo 'Non Perjadin'; } ?></a>
    <?php
}
?>