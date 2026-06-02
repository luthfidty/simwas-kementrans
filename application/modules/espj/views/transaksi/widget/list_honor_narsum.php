<?php
if ($header && $detail_pelaksana) {
    ?>
    <table class="table table-sm table-bordered mb-0" id="datatable-narsum" width="100%">
        <thead>
            <tr style="background: aliceblue;">
                <td align="center">No.</td>
                <td align="center">Nama</td>
                <td align="center">Waktu</td>
                <td align="center">Tarif SBM</td>
                <td align="center">Brutto</td>
                <td align="center">PPH</td>
                <td align="center">Nominal PPH</td>
                <td align="center">Netto</td>
            </tr>
        </thead>
        <tbody>
            <?php
            $no_pelaksana = 1;
            $tbrutto      = 0;
            $tnetto       = 0;
            if ($detail_pelaksana)
            {
                foreach ($detail_pelaksana as $row)
                {
                    $brutto  = $row->tarif_total * 1;
                    $netto   = $brutto - ($row->tarif_pph * 1);
                    $tbrutto += $brutto;
                    $tnetto  += $netto;

                    if ($sisa < 0)
                    {
                        $fcolor = 'red';
                    }
                    else
                    {
                        $fcolor = 'green';
                    }

                    if ($row->my_user == $this->auth->user_id())
                    {
                        $bgCurrentSpj    = 'tr-my-spj';
                        $fcolor          = 'white';
                        $icatatancolor   = 'fcwhite';
                        $ivisumcolor     = 'fcwhite';
                        $isignaturecolor = 'fcwhite';
                    }
                    else
                    {
                        $bgCurrentSpj    = '';
                        $fcolor          = $fcolor;
                        $icatatancolor   = 'fcred';
                        $ivisumcolor     = 'fcprimary';
                        $isignaturecolor = 'fcgreen';
                    }
                    ?>
                    <tr class="<?=$bgCurrentSpj?>">
                        <td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
                        <td data-toggle="collapse" data-target="#tr-narsum-<?=$row->id?>" aria-expanded="false" aria-controls="tr-narsum-<?=$row->id?>" class="accordion-toggle"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?php if ($show_double == true) { echo '<span class="'.$class_tr.'" id="'.$row->auditor_id.'" title="Lihat Kegiatan Lain"></span>'; }?> <?=$row->nama?> <?php if (trim($row->catatan_ppk) != '' || trim($row->catatan_bendahara) != '') { echo '<i class="ion-clipboard '.$icatatancolor.' fw800 fs16 ml-1" title="Terdapat Catatan"></i></span>'; }?> <?php if ($lampiran_visum) { echo '<i class="fa fa-vimeo '.$ivisumcolor.' fw800 fs16 ml-1" title="Visum Tersedia"></i>'; } ?> <?php if ($row->ttd == 1 && $row->ttd_img != '') { echo '<i class="fas fa-signature '.$isignaturecolor.' fw800 fs16 ml-1" title="Sudah Tanda Tangan"></i>'; } ?> <i class="fa fa-caret-down mt-2 fcorange" style="float: right;"></i></td>
                        <td align="center" width="6%" class="tvalign"><?=$row->tarif_jam * 1?> Jam</td>
                        <td align="right" width="10%" class="tvalign"><?=rupiah2($row->tarif_nominal)?></td>
                        <td align="right" width="10%" class="tvalign <?=$bgCurrentSpj?> fcgreen" style="background: aliceblue;"><?=rupiah2($brutto)?></td>
                        <td align="center" width="6%" class="tvalign"><?=$row->tarif_pph_persentase * 1?>%</td>
                        <td align="right" width="10%" class="tvalign fcred">-<?=rupiah2($row->tarif_pph)?></td>
                        <td align="right" width="10%" class="tvalign <?=$bgCurrentSpj?> fcgreen" style="background: aliceblue;"><?=rupiah2($netto)?></td>
                    </tr>
                    <tr>
                        <td class="hiddenRow" colspan="8">
                            <div class="accordian-body collapse" id="tr-narsum-<?=$row->id?>" data-parent="#datatable-narsum">
                                <table class="table table-sm table-bordered mb-0 fs14">
                                    <tr style="background: #eee;" class="fw600">
                                        <td align="center" colspan="5"><b>INFO PENGAJUAN SPJ NARASUMBER a.n <?=strtoupper($row->nama)?> - <span class="fw800 fcorange"><?=$header->kode_pengajuan?></span></b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="p-0">
                                            <table class="table mb-0">
                                                <tr>
                                                    <td width="50%" class="p-0">
                                                        <table class="table mb-0">
                                                            <tr>
                                                                <td width="30%">NIP</td>
                                                                <td width="1%">:</td>
                                                                <td><?=$row->nip?></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Nama</td>
                                                                <td width="1%">:</td>
                                                                <td><?=$row->nama?></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Jabatan</td>
                                                                <td width="1%">:</td>
                                                                <td><?=$row->jabatan?></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Pangkat Golongan</td>
                                                                <td width="1%">:</td>
                                                                <td><?php if ($row->pangkat_golongan == '' || $row->pangkat_golongan == '0') { echo '-'; } else { echo $row->pangkat_golongan; }?></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Nomor Telp</td>
                                                                <td width="1%">:</td>
                                                                <td><?php if ($row->no_telp == '' || $row->no_telp == '0') { echo '-'; } else { echo $row->no_telp; }?></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Instansi</td>
                                                                <td width="1%">:</td>
                                                                <td><?=$row->instansi?></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td width="50%" class="p-0">
                                                        <table class="table mb-0">
                                                            <tr>
                                                                <td width="30%">NPWP</td>
                                                                <td width="1%">:</td>
                                                                <td><?=$row->npwp?></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Bank Tujuan</td>
                                                                <td width="1%">:</td>
                                                                <td><?=$row->bank_kode?> - <?=$row->bank_nama?></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Rekening Tujuan</td>
                                                                <td width="1%">:</td>
                                                                <td><?=$row->rekening_no?></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Rekening Nama</td>
                                                                <td width="1%">:</td>
                                                                <td><?=$row->rekening_nama?></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Email</td>
                                                                <td width="1%">:</td>
                                                                <td><?php if ($row->email == '') { echo '-'; } else { echo $row->email; }?></td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Honorarium Narasumber</td>
                                                                <td width="1%">:</td>
                                                                <td><?=$row->sbm_honorarium_nama?></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr style="background: #eee;" class="fw600">
                                        <td align="center" colspan="5"><b>INFO PERHITUNGAN BIAYA SPJ NARASUMBER</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="p-0">
                                            <table class="table mb-0">
                                                <tr>
                                                    <td width="50%" class="p-0">
                                                        <table class="table mb-0">
                                                            <tr>
                                                                <td width="30%">Waktu</td>
                                                                <td width="1%">:</td>
                                                                <td><?=$row->tarif_jam * 1?> Jam</td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Tarif Nominal</td>
                                                                <td width="1%">:</td>
                                                                <td><?=rupiah2($row->tarif_nominal)?> per Jam</td>
                                                            </tr>
                                                            <tr>
                                                                <td width="30%">Tarif Total</td>
                                                                <td width="1%">:</td>
                                                                <td><?=rupiah2($row->tarif_total)?></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td width="50%" class="p-0">
                                                        <table class="table mb-0">
                                                            <tr>
                                                                <td>Brutto</td>
                                                                <td width="1%">Rp</td>
                                                                <td align="right" width="25%"><?=rupiah2($row->tarif_total)?></td>
                                                            </tr>
                                                            <tr style="border-bottom: 2px solid;">
                                                                <td>PPh Pasal 21(<?php if ($row->golongan_header != '') { echo ' Gol. '.$row->golongan_header.' '; } ?>Tarif <?=$row->tarif_pph_persentase * 1?>%) </td>
                                                                <td>Rp</td>
                                                                <td align="right" class="fcred">-<?=rupiah2($row->tarif_pph)?></td>
                                                            </tr>
                                                            <tr class="fw800 fcgreen">
                                                                <td>Netto</td>
                                                                <td>Rp</td>
                                                                <td align="right"><?=rupiah2($row->tarif_total - $row->tarif_pph)?></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5">Terbilang : <i><b class="fw600 fcgreen"><?=terbilang($netto)?> Rupiah</b></i></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="p-0">
                                            <table class="table table-sm m-0">
                                                <tr style="background: aliceblue;">
                                                    <td align="center" class="tvalign" width="40%">Catatan PPK</td>
                                                    <td align="center" class="tvalign" width="40%">Catatan Bendahara</td>
                                                    <td align="center" class="tvalign" width="25%">Tanda Tangan Digital</td>
                                                </tr>
                                                <tr>
                                                    <td style="height: 60px;"><?php if (trim($row->catatan_ppk) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$row->catatan_ppk."</span>"; }?></td>
                                                    <td style="height: 60px;"><?php if (trim($row->catatan_bendahara) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$row->catatan_bendahara."</span>"; }?></td>
                                                    <td style="height: 60px;" align="center">
                                                        <?php
                                                        if ($row->ttd == 0)
                                                        {
                          
                                                        }
                                                        else
                                                        {
                                                            ?>
                                                            <img src="<?=$row->ttd_img?>" style="width: 75%;">
                                                            <?php if ($row->ttd_by_name != '') { echo "<br><i class='fs12'>signature by ".$row->ttd_by_name."<br>".$row->ttd_on."</i>"; } else { echo "<i class='fs12'>signature by System - ".$row->ttd_on."</i>"; } ?>
                                                            <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                        <td class="dnone"></td>
                        <td class="dnone"></td>
                        <td class="dnone"></td>
                        <td class="dnone"></td>
                        <td class="dnone"></td>
                        <td class="dnone"></td>
                        <td class="dnone"></td>
                        <td class="dnone"></td>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
        <tfoot>
            <tr class="fw800" style="background: aliceblue;">
                <td colspan="2" align="center">Total</td>
                <td align="right"></td>
                <td align="right"></td>
                <td align="right"><?=rupiah2($tbrutto)?></td>
                <td align="right"></td>
                <td align="right"></td>
                <td align="right"><?=rupiah2($tnetto)?></td>
            </tr>
            <tr class="fw800">
                <td colspan="4">&nbsp;</td>
                <td colspan="4">
                    <div class="col-sm-12">
						<span class="fw800 fs14"><i class="fa fa-location-arrow fcgreen mr-1 fs12"></i> Status Pengajuan</span>
						<div class="card p-2 mb-2 mt-1" style="border: 1px dashed grey;box-shadow: none;">
							<span class="fw800" style="color: <?=$status_color?>;font-family: 'Source Sans Pro';text-align: -webkit-center;font-size: 20px;"><?=$status?></span>
						</div>
                        <a href="<?=site_url()?>espj/transaksi/pengajuan_narsum_review/<?=base64_encode($internal_id)?>/<?=base64_encode($header->id)?>" class="btn btn-sm btn-block btn-default mb-1" target="_blank"><i class="fa fa-search mr-2"></i>Rincian</a>
					</div>
                </td>
            </tr>
        </tfoot>
    </table>
    <?php
} else {
    ?>
    <div class="alert alert-default mt-3 mb-2" style="background:antiquewhite;"><i class="fa fa-info-circle mr-2"></i>Data tidak tersedia, silahkan klik formulir narsum dibawah jika ingin menambahkan Honorarium Narasumber</div>
    <a href="<?=site_url()?>espj/transaksi/pengajuan_narsum_formulir/<?=base64_encode($detail_penugasan->nomor_st)?>" target="_blank" class="btn btn-sm btn-default mb-1">Formulir Narasumber</a>
    <?php
}
?>

<script>
    $("#datatable-narsum").dataTable({
        "dom": '<"dt-buttons"Bfli>rtp',
        "responsive": false,
        "autoWidth": false,
        "fixedHeader": false,
        "paging": false,
        "aaSorting": [],
        "ordering": false,
        "info":     false,
        "buttons": [
            'colvis',
            'copyHtml5',
            ],
    });
</script>