<h5 class="fw800 p-2 rounded text-center mb-3" style="background: #e9e9e9;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?></h5>
<table id="datatable-belum-buat-spj" class="table table-bordered table-sm fs14">
    <thead class="fw800">
        <tr>
            <td class="align-middle" align="center" width="1%">No</td>
            <td class="align-middle" align="center" width="35%">Judul Kegiatan</td>
            <td class="align-middle" align="center" width="10%">Nomor Surat Tugas</td>
            <td class="align-middle" align="center" width="10%">Satuan Kerja / Tim Kerja</td>
            <td class="align-middle" align="center">Tanggal Mulai</td>
            <td class="align-middle" align="center">Tanggal Selesai</td>
            <td class="align-middle" align="center">Lokasi</td>
            <td class="align-middle" align="center" width="7%">Status</td>
            <td class="align-middle" align="center" width="7%">Total</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no     = 1;
        $ttotal = 0;
        for ($i = 0; $i < count($result); $i++)
        {
            $lokasi = $this->spj_model->get_lokasi($result[$i]->id);
            if ($status == '0') {
                $status_spj = 'Belum Terbit SPD';
            } else if ($status == '1') {
                $status_spj = 'Belum Buat SPJ';
            } else {
                $status_spj = '-';
            }
            $ttotal += $result[$i]->total_nominal;
            ?>
            <tr>
                <td align="center"><?=$no++?>.</td>
                <td title="<?=$result[$i]->judul?>"><?=$result[$i]->judul?></td>
                <td align="center"><?=$result[$i]->nomor_st ? $result[$i]->nomor_st : '-'?></td>
                <td align="center"><?=$result[$i]->pelaksana?><?php if ($result[$i]->pelaksana != $result[$i]->tim_kerja) { echo ' - '.$result[$i]->tim_kerja; } ?></td>
                <td align="center"><?=tanggal2($result[$i]->start_date)?></td>
                <td align="center"><?=tanggal2($result[$i]->end_date)?></td>
                <td align="center">
                    <?php
                    if ($lokasi)
                    {
                        foreach ($lokasi as $row_lokasi)
                        {
                            if ($result[$i]->jenis_perjadin == 1)
                            {
                                ?>
                                <?=$row_lokasi->negara_nama?>
                                <br>
                                <?php
                            }
                            else
                            {
                                ?>
                                <?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?>
                                <br>
                                <?php
                            }
                        }
                    }
                    ?>
                </td>
                <td align="center"><?=$status_spj?></td>
                <td class="fw600 open-detail cpointer" align="right"><?=rupiah2($result[$i]->total_nominal)?></td>
            </tr>
            <?php
        }
        ?>
    </tbody>
    <tfoot class="fw800" style="background:azure;">
        <tr>
            <td align="center" colspan="8">Grand Total</td>
            <td class="fw600" align="right"><?=rupiah2($ttotal)?></td>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable-belum-buat-spj").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
			"iDisplayLength": 50
		});
	});
</script>
