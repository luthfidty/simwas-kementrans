<?php
if ($detail) {
    echo '<div class="p-2">';
    ?>
    <div class="row mb-2">
        <div class="col-sm-10 ffRoboto">&nbsp;</div>
        <div class="col-sm-2 ffRoboto">
            <button type="button" class="btn btn-sm btn-default btn-block cetak-output-seminar-kit" id="<?=$daftar_hadir_id?>"><i class="fa fa-print mr-2"></i>Cetak</button>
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
                        <h5 class="ffSystemUi mt-3" style="font-weight:900;">Tanda Terima Seminar Kit</h5>
                        <h5 class="ffSystemUi mb-3" style="font-weight:900;">"<?php if ($detail) { echo $detail->judul; } else { echo $header->judul; } ?>"</h5>
                    </td>
                    <td width="5%">&nbsp;</td>
                </tr>
                <tr>
                    <td width="5%">&nbsp;</td>
                    <td valign="top" width="18%">Hari/Tanggal</td>
                    <td align="center" valign="top" width="3%">:</td>
                    <td colspan="4"><?php if ($detail) { echo tanggal8($detail->tanggal_awal); } else { echo tanggal8($header->start_date); } ?></td>
                    <td width="5%">&nbsp;</td>
                </tr>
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
                    <td width="20%" align="center" class="align-middle">JABATAN</td>
                    <td width="20%" align="center" class="align-middle">SATUAN KERJA</td>
                    <td width="20%" align="center" class="align-middle">TANDA TANGAN</td>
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
                            <td></td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </table>
        </td>
    </tr>
</table>

<script type="text/javascript">
    $(document).ready(function(){
        $('.cetak-output-seminar-kit').on('click', function() {
            var daftar_hadir_id = $(this).attr('id');
            var url = '<?php echo site_url(); ?>audit/manajemen/seminar_kit_cetak/' + btoa(daftar_hadir_id);
            window.open(url, '_blank');
        });
    });
</script>